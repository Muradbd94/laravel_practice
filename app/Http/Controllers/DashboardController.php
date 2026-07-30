<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return view('dashboard', compact('user'));
    }

    public function admin()
    {
        $user = Auth::user();

        if (! $user || ! $user->hasPermission('manage-users')) {
            abort(403);
        }

        return view('admin', compact('user'));
    }

    public function reports()
    {
        $user = Auth::user();

        if (! $user || ! $user->hasPermission('view-reports')) {
            abort(403);
        }

        return view('reports', compact('user'));
    }
}
