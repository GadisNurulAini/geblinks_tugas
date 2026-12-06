<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    private array $exts = ['webp', 'jpg', 'jpeg', 'png'];

    private function rules(?Product $product = null): array
    {
        return [
            'name' => ['required', 'string', 'max:100',
            Rule::unique('products', 'name')->ignore($product?->id)],
            'category' => 'required|string|max:50',
            'price' => 'required|integer|min:0',
            'summary' => 'required|string|max:200',
            'description' => 'required|string',
            'features' => 'nullable|string',
            'color' => 'required|in:pink,matcha',
            'tokopedia_url'=> 'nullable|url|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    private function prepare(array $data): array
    {
        $lines = preg_split('/\R/', $data['features'] ?? '');
        $data['features'] = array_values(array_filter(array_map('trim', $lines)));
        unset($data['image']);

        return $data;
    }

    private function saveImage(Request $request, Product $product): void
    {
        if (! $request->hasFile('image')) {
            return;
        }

        $this->deleteImages($product);

        $file = $request->file('image');
        $file->move(
            public_path('images/products'),
            $product->slug . '.' . strtolower($file->getClientOriginalExtension())
        );
    }

    private function deleteImages(Product $product): void
    {
        foreach ($this->exts as $ext) {
            $path = public_path("images/products/{$product->slug}.$ext");
            if (file_exists($path)) {
                @unlink($path);
            }
        }
    }

    public function index()
    {
        return view('admin.products.index', ['items' => Product::orderBy('id')->get()]);
    }

    public function create()
    {
        return view('admin.products.form', ['item' => new Product()]);
    }

    public function store(Request $request)
    {
        $data = $this->prepare($request->validate($this->rules()));
        $data['slug'] = Str::slug($data['name']);

        $product = Product::create($data);
        $this->saveImage($request, $product);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambah.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.form', ['item' => $product]);
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->prepare($request->validate($this->rules($product)));

        $product->update($data);
        $this->saveImage($request, $product);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diubah.');
    }

    public function destroy(Product $product)
    {
        $this->deleteImages($product);
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }
}