namaspace App\Support;
use Illuminate\Http\UploadedFile;

class UploadedFile
{
    public static function save(UploadedFile $file, string $folder): string
    {
        $name = time() , '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path("upload/$folder"), $name);

        return "uploads/$folder/$name";
    }

    public static function delete(?string $path): void
    {
        if ($path && file_exists(public_path($path))) {
            @unlink(public_path($path));
        }
    }
}