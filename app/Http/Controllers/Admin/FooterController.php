<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FooterController extends AdminSectionController
{
    public function edit(string $section): View
    {
        $resolved = $this->section($section);

        return view('admin.footer.edit', [
            'section' => $resolved,
            'profile' => $resolved->profileModel()::current(),
        ]);
    }

    public function update(string $section, Request $request): RedirectResponse
    {
        $resolved = $this->section($section);

        $data = $request->validate([
            'footer_heading' => ['required', 'string', 'max:255'],
            'footer_heading_en' => ['nullable', 'string', 'max:255'],
            'footer_text' => ['required', 'string'],
            'footer_text_en' => ['nullable', 'string'],
            'footer_tagline' => ['nullable', 'string'],
            'footer_tagline_en' => ['nullable', 'string'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_github_url' => ['nullable', 'url', 'max:255'],
            'contact_linkedin_url' => ['nullable', 'url', 'max:255'],
        ]);

        $model = $resolved->profileModel();
        $profile = $model::query()->firstOrCreate([], [
            'headline' => 'Perfil',
            'summary' => 'Perfil en preparación.',
        ]);

        $profile->fill($data)->save();

        return redirect()->route('admin.footer.edit', $resolved->value)
            ->with('status', 'Footer y contacto actualizados.');
    }
}
