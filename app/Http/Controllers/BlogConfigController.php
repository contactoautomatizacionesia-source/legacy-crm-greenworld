<?php

namespace App\Http\Controllers;

use App\Models\Option;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Intervention\Image\Facades\Image;

class BlogConfigController extends Controller
{
    public function blogConfig(Request $request)
    {
        $data = [];

        $options = json_decode(
            Option::latest()
                ->where("id", 1)
                ->where("active", 1)
                ->first()
        );
        $data["blog_config"] = json_decode($options->blog_config);

        return view("blog.config", $data);
    }

    public function configUpdate(Request $request)
    {

        $options = Option::findOrFail(1);
        $currentConfig = json_decode($options->blog_config ?? '{}', true);

        $imageData = $currentConfig['image'] ?? null;

        if ($request->hasFile('image')) {
            // Creamos el directorio si no existe
            $uploadPath = public_path('blogs');
            File::ensureDirectoryExists($uploadPath);

            $file = $request->file('image');
            $extension = 'webp';
            $imageName = 'blog_banner.' . $extension;
            $imagePath = 'blogs/' . $imageName;

            // Procesamos y guardamos la imagen con Intervention
            $img = Image::make($file->getRealPath())
                ->resize(1200, 600, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })
                ->encode($extension, 75); // calidad al 75%

            $img->save(public_path($imagePath));

            $imageData = [
                'name' => $file->getClientOriginalName(),
                'full_path' => $file->getPathname(),
                'type' => $file->getMimeType(),
                'image_name' => $imageName,
                'image' => $imagePath,
                'path' => $uploadPath,
            ];
        }

        $blogConfig = [
            'show_image' => $request->has('show_image') ? 1 : 0,
            'image' => $imageData,
            'title' => $request->title,
            'description' => $request->description,
            'slogan' => $request->slogan,
        ];

        $options->blog_config = json_encode($blogConfig);
        $options->save();

        return view('blog.config', [
            'blog_config' => json_decode($options->blog_config)
        ]);
    }

    public function getBlogConfig(Request $request)
    {
        $options = json_decode(
            Option::latest()
                ->where("id", 1)
                ->where("active", 1)
                ->first()
        );
        $blog_config = json_decode($options->blog_config);

        return response()->json($blog_config);
    }
}
