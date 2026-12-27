<?php

namespace App\Http\Controllers\creator;

use App\Http\Controllers\Controller;
use App\Http\Resources\MediaResource;
use App\Models\Category;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $media = Media::with("category")->get();

        return  MediaResource::collection($media);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'required|string',
            'thumbnail' => 'required|file|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'url' => 'required|file|mimes:mp4,mov,avi,wmv|max:102400',
            'status' => 'required|in:on going,finshed,upcoming',
            'category_id' => 'required|exists:category,id',
        ]);

        $request->merge([
            'thumbnail' => $request->file('thumbnail')->store('thumbnails', 'public'),
            'url' => $request->file('url')->store('media', 'public'),
        ]);

        $request['slug'] = Str::slug($request->title) . "-" . Str::random(5);
        // dd($request);
        Media::create($request->all());

        return response()->json(['status' => 'success', 'message' => "Media created successfully"], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Media $media)
    {
        $media->load('category');

        return new MediaResource($media);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Media $media)
    {

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Media $media)
    {
        $request->validate([
            'title' => 'sometimes|string|max:200',
            'description' => 'sometimes|string',
            'thumbnail' => 'sometimes|file|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'url' => 'sometimes|file|mimes:mp4,mov,avi,wmv|max:102400',
            'status' => 'sometimes|in:on going,finshed,upcoming',
            'category_id' => 'sometimes|exists:category,id',
        ]);

        $data = $request->only(['title', 'description', 'status', 'category_id']);

        if ($request->hasFile('thumbnail')) {
            $this->deleteStoredFile($media->thumbnail);
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        if ($request->hasFile('url')) {
            $this->deleteStoredFile($media->url);
            $data['url'] = $request->file('url')->store('media', 'public');
        }

        if ($request->filled('title')) {
            $data['slug'] = Str::slug($request->input('title')) . '-' . Str::random(5);
        }

        $media->update($data);

        return response()->json(['status' => 'success', 'message' => "Media updated successfully"]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Media $media)
    {
        $this->deleteStoredFile($media->thumbnail);
        $this->deleteStoredFile($media->url);
        $media->delete();
        return response()->json(['status' => 'success', 'message' => "Media deleted successfully"]);
    }

    private function deleteStoredFile(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    public function move(Request $request, Media $media)
    {
         $validated = $request->validate([
            'category_id' => 'required|exists:category,id',
        ]);

        $media->update([
            'category_id' => $validated['category_id'],
        ]);

        $media->load('category');

        return new MediaResource($media);
    }
}
