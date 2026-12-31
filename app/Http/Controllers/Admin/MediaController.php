<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends AdminSectionController
{
    public function index(string $section): View
    {
        $resolved = $this->section($section);
        $model = $resolved->mediaModel();

        return view('admin.media.index', [
            'section' => $resolved,
            'media' => $model::query()->orderByDesc('created_at')->get(),
        ]);
    }

    public function store(string $section, Request $request): RedirectResponse
    {
        $resolved = $this->section($section);
        $data = $request->validate([
            'image' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'name' => ['nullable', 'string', 'max:255'],
            'alt_text' => ['required', 'string', 'max:255'],
        ]);

        $file = $request->file('image');
        $path = $file->store($resolved->value, 'public');
        $dimensions = @getimagesize($file->getRealPath());

        $resolved->mediaModel()::query()->create([
            'path' => $path,
            'name' => filled($data['name'] ?? null)
                ? $data['name']
                : pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
            'alt_text' => $data['alt_text'],
            'width' => $dimensions[0] ?? null,
            'height' => $dimensions[1] ?? null,
            'mime' => $file->getMimeType() ?: 'application/octet-stream',
            'size_bytes' => $file->getSize(),
        ]);

        return redirect()->route('admin.media.index', $resolved->value)
            ->with('status', 'Imagen subida.');
    }

    public function destroy(string $section, string $media): RedirectResponse
    {
        $resolved = $this->section($section);
        $model = $resolved->mediaModel();
        $record = $model::query()->findOrFail($media);

        Storage::disk('public')->delete($record->path);
        $record->delete();

        return redirect()->route('admin.media.index', $resolved->value)
            ->with('status', 'Imagen eliminada.');
    }
}
