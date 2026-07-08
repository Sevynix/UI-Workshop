<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $now = now();
        $currentMonthStart = $now->copy()->startOfMonth();
        $lastMonthStart = $now->copy()->subMonth()->startOfMonth();
        $lastMonthEnd = $now->copy()->subMonth()->endOfMonth();

        // Calculate Totals
        $totalRevenue = \App\Models\Order::sum('total');
        $totalOrdersCount = \App\Models\Order::count();
        $averageOrderValue = $totalOrdersCount > 0 ? $totalRevenue / $totalOrdersCount : 0;

        // Calculate Percentages
        $calculatePercentageSum = function($queryCallback) use ($currentMonthStart, $lastMonthStart, $lastMonthEnd) {
            $current = $queryCallback(\App\Models\Order::where('created_at', '>=', $currentMonthStart))->sum('total');
            $last = $queryCallback(\App\Models\Order::whereBetween('created_at', [$lastMonthStart, $lastMonthEnd]))->sum('total');
            if ($last == 0) return $current > 0 ? 100 : 0;
            return round((($current - $last) / $last) * 100, 1);
        };

        $calculatePercentageCount = function($queryCallback) use ($currentMonthStart, $lastMonthStart, $lastMonthEnd) {
            $current = $queryCallback(\App\Models\Order::where('created_at', '>=', $currentMonthStart))->count();
            $last = $queryCallback(\App\Models\Order::whereBetween('created_at', [$lastMonthStart, $lastMonthEnd]))->count();
            if ($last == 0) return $current > 0 ? 100 : 0;
            return round((($current - $last) / $last) * 100, 1);
        };

        $revenuePercentage = $calculatePercentageSum(fn($q) => $q);
        $ordersPercentage = $calculatePercentageCount(fn($q) => $q);
        
        // Calculate average order value percentage change
        $currentMonthOrders = \App\Models\Order::where('created_at', '>=', $currentMonthStart)->count();
        $currentMonthRevenue = \App\Models\Order::where('created_at', '>=', $currentMonthStart)->sum('total');
        $currentAov = $currentMonthOrders > 0 ? $currentMonthRevenue / $currentMonthOrders : 0;

        $lastMonthOrders = \App\Models\Order::whereBetween('created_at', [$lastMonthStart, $lastMonthEnd])->count();
        $lastMonthRevenue = \App\Models\Order::whereBetween('created_at', [$lastMonthStart, $lastMonthEnd])->sum('total');
        $lastAov = $lastMonthOrders > 0 ? $lastMonthRevenue / $lastMonthOrders : 0;

        $aovPercentage = 0;
        if ($lastAov == 0) {
            $aovPercentage = $currentAov > 0 ? 100 : 0;
        } else {
            $aovPercentage = round((($currentAov - $lastAov) / $lastAov) * 100, 1);
        }

        $lastMonthName = $lastMonthStart->format('M Y');

        // Best Sellers
        $bestSellers = \App\Models\Product::withCount('orderItems as sales_count')
            ->having('sales_count', '>', 0)
            ->orderByDesc('sales_count')
            ->take(3)
            ->get();

        // Recent Orders
        $recentOrders = \App\Models\Order::with(['user', 'items.product'])
            ->latest()
            ->take(5)
            ->get();

        // Chart Data (Weekly: Last 7 Days)
        $weeklyLabels = [];
        $weeklyData = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = now()->subDays($i);
            $weeklyLabels[] = $day->format('D');
            $weeklyData[] = \App\Models\Order::whereDate('created_at', $day)->sum('total');
        }

        // Chart Data (Monthly: Last 6 Months)
        $monthlyLabels = [];
        $monthlyData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthlyLabels[] = $month->format('M');
            $monthlyData[] = \App\Models\Order::whereYear('created_at', $month->year)
                                            ->whereMonth('created_at', $month->month)
                                            ->sum('total');
        }

        // Chart Data (Yearly: Last 5 Years)
        $yearlyLabels = [];
        $yearlyData = [];
        for ($i = 4; $i >= 0; $i--) {
            $year = now()->subYears($i);
            $yearlyLabels[] = $year->format('Y');
            $yearlyData[] = \App\Models\Order::whereYear('created_at', $year->year)->sum('total');
        }

        return view('admin.dashboard', compact(
            'totalRevenue',
            'totalOrdersCount',
            'averageOrderValue',
            'revenuePercentage',
            'ordersPercentage',
            'aovPercentage',
            'lastMonthName',
            'bestSellers',
            'recentOrders',
            'weeklyLabels', 'weeklyData',
            'monthlyLabels', 'monthlyData',
            'yearlyLabels', 'yearlyData'
        ));
    }
}
