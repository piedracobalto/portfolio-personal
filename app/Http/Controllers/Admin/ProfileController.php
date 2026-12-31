<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Section;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProfileController extends AdminSectionController
{
    public function edit(string $section): View
    {
        $resolved = $this->section($section);

        return view('admin.profile.edit', [
            'section' => $resolved,
            'profile' => $resolved->profileModel()::current(),
        ]);
    }

    public function update(string $section, Request $request): RedirectResponse
    {
        $resolved = $this->section($section);
        $data = $request->validate([
            'headline' => ['required', 'string', 'max:255'],
            'headline_en' => ['nullable', 'string', 'max:255'],
            'summary' => ['required', 'string', 'max:5000'],
            'summary_en' => ['nullable', 'string', 'max:5000'],
        ]);

        $profile = $resolved->profileModel()::query()->firstOrNew([]);
        $profile->fill($data)->save();

        return redirect()->route('admin.profile.edit', $resolved->value)
            ->with('status', 'Perfil actualizado.');
    }

    public function storeBlock(string $section, Request $request): RedirectResponse
    {
        $resolved = $this->section($section);
        $profile = $this->profile($resolved);

        $data = $this->validatedBlock($request);
        $data['sort_order'] = (int) $profile->blocks()->max('sort_order') + 1;

        $profile->blocks()->create($data);

        return redirect()->route('admin.profile.edit', $resolved->value)
            ->with('status', 'Bloque agregado.');
    }

    public function updateBlock(string $section, string $block, Request $request): RedirectResponse
    {
        $resolved = $this->section($section);
        $profile = $this->profile($resolved);
        $record = $this->findBlock($resolved, $profile->getKey(), $block);
        $record->update($this->validatedBlock($request));

        return redirect()->route('admin.profile.edit', $resolved->value)
            ->with('status', 'Bloque actualizado.');
    }

    public function destroyBlock(string $section, string $block): RedirectResponse
    {
        $resolved = $this->section($section);
        $profile = $this->profile($resolved);
        $this->findBlock($resolved, $profile->getKey(), $block)->delete();
        $this->normalizeOrder($resolved, $profile->getKey());

        return redirect()->route('admin.profile.edit', $resolved->value)
            ->with('status', 'Bloque eliminado.');
    }

    public function moveBlock(string $section, string $block, Request $request): RedirectResponse
    {
        $resolved = $this->section($section);
        $profile = $this->profile($resolved);
        $direction = $request->input('direction') === 'up' ? 'up' : 'down';
        $this->normalizeOrder($resolved, $profile->getKey());

        $blocks = $resolved->profileBlockModel()::query()
            ->where('profile_id', $profile->getKey())
            ->orderBy('sort_order')
            ->get()
            ->values();

        $index = $blocks->search(fn ($item): bool => $item->getKey() === $block);
        abort_if($index === false, 404);

        $target = $direction === 'up' ? $index - 1 : $index + 1;

        if ($target >= 0 && $target < $blocks->count()) {
            $current = $blocks[$index];
            $other = $blocks[$target];
            $currentOrder = $current->sort_order;

            $current->update(['sort_order' => $other->sort_order]);
            $other->update(['sort_order' => $currentOrder]);
        }

        return redirect()->route('admin.profile.edit', $resolved->value)
            ->with('status', 'Orden actualizado.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedBlock(Request $request): array
    {
        return $request->validate([
            'kicker' => ['nullable', 'string', 'max:60'],
            'kicker_en' => ['nullable', 'string', 'max:60'],
            'title' => ['nullable', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:200000'],
            'body_en' => ['nullable', 'string', 'max:200000'],
        ]);
    }

    private function profile(Section $section): object
    {
        $model = $section->profileModel();

        return $model::query()->firstOrCreate([], [
            'headline' => 'Perfil',
            'summary' => 'Perfil en preparación.',
        ]);
    }

    private function findBlock(Section $section, string $profileId, string $blockId): object
    {
        return $section->profileBlockModel()::query()
            ->where('profile_id', $profileId)
            ->findOrFail($blockId);
    }

    private function normalizeOrder(Section $section, string $profileId): void
    {
        $blocks = $section->profileBlockModel()::query()
            ->where('profile_id', $profileId)
            ->orderBy('sort_order')
            ->orderBy('created_at')
            ->get()
            ->values();

        foreach ($blocks as $index => $item) {
            if ($item->sort_order !== $index) {
                $item->update(['sort_order' => $index]);
            }
        }
    }
}
