<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __invoke(Request $request, DashboardController $dashboard): View
    {
        $user = $request->user();

        if ($user === null) {
            return view('admin.auth.login');
        }

        if (! $user->can('admin')) {
            abort(403);
        }

        return $dashboard();
    }
}
