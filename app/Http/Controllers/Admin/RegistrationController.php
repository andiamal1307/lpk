<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Module;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RegistrationController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('cartItems.module');

        // Date range filter
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Search by name or email
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $registrations = $query->latest()->paginate(15)->appends($request->only(['search', 'date_from', 'date_to']));
        
        // Statistics
        $stats = [
            'total_registrations' => User::count(),
            'today_registrations' => User::whereDate('created_at', today())->count(),
            'this_week' => User::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'this_month' => User::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count()
        ];

        // Registration trend (last 7 days)
        $registrationTrend = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $registrationTrend[] = [
                'date' => $date->format('M j'),
                'count' => User::whereDate('created_at', $date)->count()
            ];
        }

        return view('admin.registrations.index', compact('registrations', 'stats', 'registrationTrend'));
    }

    public function show(User $registration)
    {
        $registration->load('cartItems.module');
        
        $userStats = [
            'total_modules' => $registration->cartItems()->count(),
            'total_spent' => $registration->cartItems()->with('module')->get()->sum(fn($item) => $item->module->price ?? 0),
            'join_date' => $registration->created_at,
            'last_activity' => $registration->updated_at
        ];

        return view('admin.registrations.show', compact('registration', 'userStats'));
    }
}