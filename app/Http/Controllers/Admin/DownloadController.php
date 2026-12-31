<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DownloadController extends AdminSectionController
{
    public function index(string $section): View
    {
        $resolved = $this->section($section);
        $model = $resolved->downloadableModel();

        $downloads = $model::query()
            ->orderByRaw('published_at IS NULL')
            ->orderByDesc('created_at')
            ->get();

        return view('admin.downloads.index', [
            'section' => $resolved,
            'downloads' => $downloads,
        ]);
    }

    public function create(string $section): View
    {
        $resolved = $this->section($section);
        $model = $resolved->downloadableModel();

        return view('admin.downloads.form', [
            'section' => $resolved,
            'downloadable' => new $model,
        ]);
    }

    public function store(string $section, Request $request): RedirectResponse
    {
        $resolved = $this->section($section);
        $data = $this->validated($request);
        $file = $request->file('file');
        $disk = (string) config('filesystems.download_disk', 'local-private');
        $path = $file->store($resolved->value, $disk);

        $resolved->downloadableModel()::query()->create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'disk' => $disk,
            'path' => $path,
            'filename' => ($data['filename'] ?? null) ?: $file->getClientOriginalName(),
            'size_bytes' => $file->getSize(),
            'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
            'version' => $data['version'] ?? null,
            'format' => $data['format'] ?? null,
            'downloads_count' => 0,
            'published_at' => $request->boolean('published') ? now() : null,
        ]);

        return redirect()->route('admin.downloads.index', $resolved->value)
            ->with('status', 'Descargable creado.');
    }

    public function edit(string $section, string $downloadable): View
    {
        $resolved = $this->section($section);
        $model = $resolved->downloadableModel();

        return view('admin.downloads.form', [
            'section' => $resolved,
            'downloadable' => $model::query()->findOrFail($downloadable),
        ]);
    }

    public function update(string $section, string $downloadable, Request $request): RedirectResponse
    {
        $resolved = $this->section($section);
        $model = $resolved->downloadableModel();
        $record = $model::query()->findOrFail($downloadable);
        $data = $this->validated($request, true);

        $attributes = [
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'filename' => ($data['filename'] ?? null) ?: $record->filename,
            'version' => $data['version'] ?? null,
            'format' => $data['format'] ?? null,
            'published_at' => $request->boolean('published') ? ($record->published_at ?? now()) : null,
        ];

        if ($request->hasFile('file')) {
            $oldDisk = Storage::disk($record->disk);
            if ($record->path !== '' && $oldDisk->exists($record->path)) {
                $oldDisk->delete($record->path);
            }

            $file = $request->file('file');
            $disk = (string) config('filesystems.download_disk', 'local-private');
            $attributes['disk'] = $disk;
            $attributes['path'] = $file->store($resolved->value, $disk);
            $attributes['filename'] = filled($data['filename'] ?? null) ? $data['filename'] : $file->getClientOriginalName();
            $attributes['description'] = $data['description'] ?? null;
            $attributes['size_bytes'] = $file->getSize();
            $attributes['mime_type'] = $file->getMimeType() ?: 'application/octet-stream';
        }

        $record->update($attributes);

        return redirect()->route('admin.downloads.index', $resolved->value)
            ->with('status', 'Descargable actualizado.');
    }

    public function destroy(string $section, string $downloadable): RedirectResponse
    {
        $resolved = $this->section($section);
        $model = $resolved->downloadableModel();
        $record = $model::query()->findOrFail($downloadable);

        Storage::disk($record->disk)->delete($record->path);
        $record->delete();

        return redirect()->route('admin.downloads.index', $resolved->value)
            ->with('status', 'Descargable eliminado.');
    }

    public function toggle(string $section, string $downloadable): RedirectResponse
    {
        $resolved = $this->section($section);
        $model = $resolved->downloadableModel();
        $record = $model::query()->findOrFail($downloadable);

        $record->update([
            'published_at' => $record->published_at === null ? now() : null,
        ]);

        return back()->with('status', $record->published_at === null ? 'Descargable despublicado.' : 'Descargable publicado.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, bool $updating = false): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'filename' => ['nullable', 'string', 'max:255'],
            'version' => ['nullable', 'string', 'max:60'],
            'format' => ['nullable', 'string', 'max:60'],
            'file' => [$updating ? 'nullable' : 'required', 'file', 'max:51200'],
            'published' => ['nullable', 'boolean'],
        ]);
    }
}
