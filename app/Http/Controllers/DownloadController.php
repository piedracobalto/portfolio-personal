<?php

namespace App\Http\Controllers;

use App\Enums\Section;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DownloadController extends Controller
{
    public function __invoke(string $ulid): StreamedResponse|RedirectResponse
    {
        $downloadable = null;

        foreach (Section::cases() as $section) {
            $found = $section->downloadableModel()::query()
                ->published()
                ->whereKey($ulid)
                ->first();

            if ($found !== null) {
                $downloadable = $found;
                break;
            }
        }

        abort_if($downloadable === null, 404);

        $disk = Storage::disk($downloadable->disk);
        abort_unless($disk->exists($downloadable->path), 404);

        $downloadable->increment('downloads_count');

        if (in_array($downloadable->disk, ['r2', 's3'], true)) {
            return redirect()->away($disk->temporaryUrl(
                $downloadable->path,
                now()->addMinutes(5),
                ['ResponseContentDisposition' => 'attachment; filename="'.addslashes($downloadable->filename).'"'],
            ));
        }

        return $disk->download($downloadable->path, $downloadable->filename);
    }
}
