<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:5120'
        ]);

        $path = $request->file('file')->store('uploads');

        $media = Media::create([
            'file_name' => $request->file('file')->getClientOriginalName(),
            'file_path' => $path,
            'mime_type' => $request->file('file')->getMimeType(),
            'user_id' => auth()->id()
        ]);

        return response()->json($media, 201);
    }

    public function destroy(Media $media)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }
        Storage::delete($media->file_path);
        $media->delete();

        return response()->json(['message' => 'File deleted']);
    }
}
