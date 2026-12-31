<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Section;
use App\Http\Controllers\Controller;
use App\Models\Core\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function edit(): View
    {
        $sectionContacts = [];

        foreach (Section::cases() as $section) {
            $sectionContacts[$section->value] = $section->profileModel()::current()?->contact_email;
        }

        return view('admin.settings.edit', [
            'settings' => Setting::asArray(),
            'sectionContacts' => $sectionContacts,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'contact_email' => ['nullable', 'email', 'max:255'],
            'section_emails' => ['nullable', 'array'],
            'section_emails.*' => ['nullable', 'email', 'max:255'],
            'github_url' => ['nullable', 'url:http,https', 'max:255'],
            'linkedin_url' => ['nullable', 'url:http,https', 'max:255'],
        ]);

        Setting::put('contact_email', $data['contact_email'] ?? null);
        Setting::put('github_url', $data['github_url'] ?? null);
        Setting::put('linkedin_url', $data['linkedin_url'] ?? null);

        foreach (Section::cases() as $section) {
            $key = "section_emails.{$section->value}";

            if (! array_key_exists($section->value, $data['section_emails'] ?? [])) {
                continue;
            }

            $model = $section->profileModel();
            $profile = $model::query()->firstOrCreate([], [
                'headline' => 'Perfil',
                'summary' => 'Perfil en preparación.',
            ]);

            $profile->update([
                'contact_email' => filled($data['section_emails'][$section->value] ?? null)
                    ? $data['section_emails'][$section->value]
                    : null,
            ]);
        }

        return redirect()->route('admin.settings.edit')
            ->with('status', 'Mails y ajustes actualizados.');
    }
}
