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
            'name'     => ['required', 'string', 'max:100',
                        Rule::unique('products', 'name')->ignore($product?->id)],
            'category' => 'required|string|max:50',
            'price'    => 'required|integer|min:0',
            'image'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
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
        $data = $request->validate($this->rules());
        unset($data['image']);

        $data['slug'] = Str::slug($data['name']);

        // Nilai bawaan untuk kolom yang tidak ada di form
        $data['summary']     = $data['category'];
        $data['description'] = 'Produk ' . $data['name'];
        $data['features']    = [];
        $data['color']       = 'pink';
        $data['emoji']       = '💗';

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
        $data = $request->validate($this->rules($product));
        unset($data['image']);

        $product->update($data); // slug dan kolom lain tidak diubah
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