<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Section;
use App\Enums\SocialPlatform;
use App\Models\Core\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class FooterController extends AdminSectionController
{
    public function edit(string $section): View
    {
        $resolved = $this->section($section);
        $profile = $resolved->profileModel()::current();

        return view('admin.footer.edit', [
            'section' => $resolved,
            'profile' => $profile,
            'socialLinks' => $profile?->socialLinks ?? collect(),
            'platforms' => SocialPlatform::cases(),
            'mainEmail' => Setting::get('contact_email'),
        ]);
    }

    public function update(string $section, Request $request): RedirectResponse
    {
        $resolved = $this->section($section);

        $data = $request->validate([
            'footer_heading' => ['required', 'string', 'max:255'],
            'footer_heading_en' => ['nullable', 'string', 'max:255'],
            'footer_text' => ['required', 'string', 'max:2000'],
            'footer_text_en' => ['nullable', 'string', 'max:2000'],
            'footer_tagline' => ['nullable', 'string', 'max:500'],
            'footer_tagline_en' => ['nullable', 'string', 'max:500'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_github_url' => ['nullable', 'url:http,https', 'max:255'],
            'contact_linkedin_url' => ['nullable', 'url:http,https', 'max:255'],
        ]);

        $profile = $this->profile($resolved);
        $profile->fill($data)->save();

        return redirect()->route('admin.footer.edit', $resolved->value)
            ->with('status', 'Footer y contacto actualizados.');
    }

    public function storeSocialLink(string $section, Request $request): RedirectResponse
    {
        $resolved = $this->section($section);
        $profile = $this->profile($resolved);
        $data = $this->validatedSocialLink($request, $resolved, $profile->getKey());

        $profile->socialLinks()->create($data);

        return redirect()->route('admin.footer.edit', $resolved->value)
            ->with('status', 'Red social agregada.');
    }

    public function updateSocialLink(string $section, string $socialLink, Request $request): RedirectResponse
    {
        $resolved = $this->section($section);
        $profile = $this->profile($resolved);
        $record = $this->findSocialLink($resolved, $profile->getKey(), $socialLink);
        $record->update($this->validatedSocialLink($request, $resolved, $profile->getKey(), $record->getKey()));

        return redirect()->route('admin.footer.edit', $resolved->value)
            ->with('status', 'Red social actualizada.');
    }

    public function destroySocialLink(string $section, string $socialLink): RedirectResponse
    {
        $resolved = $this->section($section);
        $profile = $this->profile($resolved);
        $this->findSocialLink($resolved, $profile->getKey(), $socialLink)->delete();

        return redirect()->route('admin.footer.edit', $resolved->value)
            ->with('status', 'Red social eliminada.');
    }

    /**
     * @return array{platform: string, url: string}
     */
    private function validatedSocialLink(Request $request, Section $section, string $profileId, ?string $ignoreId = null): array
    {
        $data = $request->validate([
            'platform' => ['required', Rule::enum(SocialPlatform::class)],
            'url' => ['required', 'url:http,https', 'max:255'],
        ]);

        $duplicate = $section->socialLinkModel()::query()
            ->where('profile_id', $profileId)
            ->where('platform', $data['platform'])
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages([
                'platform' => 'Ya agregaste esta red social en esta sección.',
            ]);
        }

        return $data;
    }

    private function profile(Section $section): object
    {
        $model = $section->profileModel();

        return $model::query()->firstOrCreate([], [
            'headline' => 'Perfil',
            'summary' => 'Perfil en preparación.',
        ]);
    }

    private function findSocialLink(Section $section, string $profileId, string $socialLinkId): object
    {
        return $section->socialLinkModel()::query()
            ->where('profile_id', $profileId)
            ->findOrFail($socialLinkId);
    }
}
