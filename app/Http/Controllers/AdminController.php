<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Models\Category;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'modules'    => Module::count(),
            'categories' => Category::count(),
            'users'      => User::where('role', 'user')->count(),
        ];
        return view('admin.dashboard', compact('stats'));
    }
}
