<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImportPostImageRequest;
use App\Http\Requests\StorePostImageRequest;
use App\Support\RemoteImage;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class PostImageController extends Controller
{
    /**
     * Store an image uploaded from the post body editor.
     * It stays unattached until a post that embeds it is saved.
     */
    public function store(StorePostImageRequest $request): JsonResponse
    {
        $file = $request->file('image');
        $path = $file->store('post-images', 'public');

        if ($path === false) {
            throw new RuntimeException("Failed to store [{$file->getClientOriginalName()}].");
        }

        $image = $request->user()->postImages()->create([
            'original_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'disk' => 'public',
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
        ]);

        return response()->json([
            'id' => $image->id,
            'url' => $image->url,
        ], 201);
    }

    /**
     * Copy an image from another site (embedded in content pasted into the editor)
     * into the editor images, since the saved body may only show images stored here.
     */
    public function import(ImportPostImageRequest $request, RemoteImage $remote): JsonResponse
    {
        try {
            $file = $remote->fetch($request->validated('url'));
        } catch (RuntimeException $e) {
            Log::info('Editor image import failed.', ['url' => $request->validated('url'), 'reason' => $e->getMessage()]);

            throw ValidationException::withMessages([
                'url' => '이미지를 가져오지 못했습니다.',
            ]);
        }

        $path = 'post-images/'.Str::random(40).'.'.$file['extension'];

        if (! Storage::disk('public')->put($path, $file['contents'])) {
            throw new RuntimeException("Failed to store [{$path}].");
        }

        $image = $request->user()->postImages()->create([
            'original_name' => $file['name'],
            'file_path' => $path,
            'disk' => 'public',
            'file_size' => strlen($file['contents']),
            'mime_type' => $file['mime'],
        ]);

        return response()->json([
            'id' => $image->id,
            'url' => $image->url,
        ], 201);
    }
}
