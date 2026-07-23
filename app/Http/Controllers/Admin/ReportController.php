<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Module;
use App\Models\Category;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function statistics(Request $request)
    {
        // Basic statistics
        $stats = [
            'total_users' => User::count(),
            'total_modules' => Module::count(),
            'total_categories' => Category::count(),
            'total_sales' => CartItem::with('module')->get()->sum(fn($item) => $item->module->price ?? 0),
            'total_enrollments' => CartItem::count(),
        ];

        // User registration trend (last 30 days)
        $userTrend = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $userTrend[] = [
                'date' => $date->format('M j'),
                'count' => User::whereDate('created_at', $date)->count()
            ];
        }

        // Most popular modules
        $popularModules = Module::withCount('cartItems')
            ->orderBy('cart_items_count', 'desc')
            ->take(10)
            ->get();

        // Sales by category
        $categoryStats = Category::with(['modules.cartItems.module'])
            ->get()
            ->map(function($category) {
                $totalSales = $category->modules->sum(function($module) {
                    return $module->cartItems->sum(fn($item) => $module->price ?? 0);
                });
                $totalEnrollments = $category->modules->sum(fn($module) => $module->cartItems->count());
                
                return [
                    'name' => $category->name,
                    'total_sales' => $totalSales,
                    'total_enrollments' => $totalEnrollments,
                    'module_count' => $category->modules->count()
                ];
            })
            ->sortByDesc('total_sales');

        // Monthly revenue trend (last 12 months)
        $monthlyRevenue = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $revenue = CartItem::whereMonth('created_at', $date->month)
                              ->whereYear('created_at', $date->year)
                              ->with('module')
                              ->get()
                              ->sum(fn($item) => $item->module->price ?? 0);
            
            $monthlyRevenue[] = [
                'month' => $date->format('M Y'),
                'revenue' => $revenue
            ];
        }

        return view('admin.reports.statistics', compact(
            'stats', 
            'userTrend', 
            'popularModules', 
            'categoryStats', 
            'monthlyRevenue'
        ));
    }

    public function financial(Request $request)
    {
        // Date range filter
        $dateFrom = $request->input('date_from', now()->startOfMonth()->toDateString());
        $dateTo = $request->input('date_to', now()->toDateString());

        // Financial overview
        $totalRevenue = CartItem::whereBetween('created_at', [$dateFrom, $dateTo])
            ->with('module')
            ->get()
            ->sum(fn($item) => $item->module->price ?? 0);

        $totalTransactions = CartItem::whereBetween('created_at', [$dateFrom, $dateTo])->count();
        
        $averageOrderValue = $totalTransactions > 0 ? $totalRevenue / $totalTransactions : 0;

        // Revenue by day
        $dailyRevenue = [];
        $startDate = Carbon::parse($dateFrom);
        $endDate = Carbon::parse($dateTo);
        
        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            $dayRevenue = CartItem::whereDate('created_at', $date)
                ->with('module')
                ->get()
                ->sum(fn($item) => $item->module->price ?? 0);
            
            $dailyRevenue[] = [
                'date' => $date->format('M j'),
                'revenue' => $dayRevenue
            ];
        }

        // Top selling modules
        $topSellingModules = Module::with(['cartItems' => function($query) use ($dateFrom, $dateTo) {
                $query->whereBetween('created_at', [$dateFrom, $dateTo]);
            }])
            ->get()
            ->map(function($module) {
                return [
                    'title' => $module->title,
                    'sales_count' => $module->cartItems->count(),
                    'revenue' => $module->cartItems->count() * ($module->price ?? 0),
                    'price' => $module->price ?? 0
                ];
            })
            ->where('sales_count', '>', 0)
            ->sortByDesc('revenue')
            ->take(10);

        // Revenue by category
        $revenueByCategory = Category::with(['modules.cartItems' => function($query) use ($dateFrom, $dateTo) {
                $query->whereBetween('created_at', [$dateFrom, $dateTo]);
            }])
            ->get()
            ->map(function($category) {
                $revenue = $category->modules->sum(function($module) {
                    return $module->cartItems->count() * ($module->price ?? 0);
                });
                
                return [
                    'name' => $category->name,
                    'revenue' => $revenue,
                    'transactions' => $category->modules->sum(fn($module) => $module->cartItems->count())
                ];
            })
            ->where('revenue', '>', 0)
            ->sortByDesc('revenue');

        return view('admin.reports.financial', compact(
            'totalRevenue',
            'totalTransactions', 
            'averageOrderValue',
            'dailyRevenue',
            'topSellingModules',
            'revenueByCategory',
            'dateFrom',
            'dateTo'
        ));
    }
}