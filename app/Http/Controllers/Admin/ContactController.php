<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Core\ContactMessage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ContactController extends Controller
{
    public function index(): View
    {
        $messages = ContactMessage::query()
            ->orderByRaw('read_at IS NULL DESC')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(50);

        return view('admin.contacts.index', [
            'messages' => $messages,
        ]);
    }

    public function toggle(string $message): RedirectResponse
    {
        $record = ContactMessage::query()->findOrFail($message);
        $record->update(['read_at' => $record->read_at === null ? now() : null]);

        return back()->with('status', $record->read_at === null ? 'Mensaje marcado como no leído.' : 'Mensaje marcado como leído.');
    }

    public function destroy(string $message): RedirectResponse
    {
        ContactMessage::query()->findOrFail($message)->delete();

        return redirect()->route('admin.contacts.index')
            ->with('status', 'Mensaje eliminado.');
    }
}
