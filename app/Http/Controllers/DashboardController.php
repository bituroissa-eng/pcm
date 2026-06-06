<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\PurchaseItem;
use App\Models\HelpDeskTicket;
use App\Models\SystemSetting;
use App\Models\User;
use App\Models\UserCategory;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user && !$user->hasPagePermission('dashboard', 'view')) {
            abort(403, 'You do not have permission to view the dashboard.');
        }

        // System expiry
        $installedAt   = Carbon::parse(SystemSetting::getValue('system_installed_at', now()->toDateString()));
        $expiryDays    = (int) SystemSetting::getValue('system_expiry_days', 365);
        $expiryDate    = $installedAt->copy()->addDays($expiryDays);
        $daysLeft      = (int) now()->diffInDays($expiryDate, false);

        // Daily products sold (qty)
        $dailySoldQty = SaleItem::whereHas('sale', fn($q) => $q->whereDate('sale_date', today()))
                                ->sum('quantity');

        // Today's revenue
        $dailyRevenue = Sale::whereDate('sale_date', today())->sum('total_amount');

        // Total sales (all time)
        $totalSalesCount = Sale::count();

        // Total products
        $totalProducts = Product::count();

        // Low stock (qty < 5) for products that have purchase history
        $lowStockProducts = Product::where('quantity', '<', 5)
            ->whereHas('purchaseItems')
            ->with('category')
            ->get();
        $lowStockCount    = $lowStockProducts->count();

        // Expiring within 5 days
        $expiringItems = PurchaseItem::with('product')
            ->whereNotNull('expiry_date')
            ->where('expiry_date', '>=', today()->toDateString())
            ->where('expiry_date', '<=', today()->addDays(5)->toDateString())
            ->whereHas('product', fn($q) => $q->where('quantity', '>', 0))
            ->get();
        $expiringCount = $expiringItems->count();

        // Weekly sales trend
        $salesTrend = [];
        for ($i = 6; $i >= 0; $i--) {
            $date   = today()->subDays($i);
            $amount = Sale::whereDate('sale_date', $date)->sum('total_amount');
            $qty    = SaleItem::whereHas('sale', fn($q) => $q->whereDate('sale_date', $date))->sum('quantity');
            $salesTrend[] = [
                'label'  => $date->format('D'),
                'date'   => $date->format('M j'),
                'amount' => $amount,
                'qty'    => $qty,
            ];
        }

        // Help desk tickets
        if ($user->role === 'super-admin') {
            $helpDeskTickets = HelpDeskTicket::with('user')->latest()->get();
        } else {
            $helpDeskTickets = HelpDeskTicket::with('user')->where('user_id', $user->id)->latest()->get();
        }
        $openTicketsCount = HelpDeskTicket::where('status', 'open')->count();

        // Members (admin only)
        $members = ($user->role === 'super-admin')
            ? User::with('userCategory')->latest()->get()
            : collect();

        // User categories
        $userCategories = UserCategory::withCount('users')->get();

        return view('dashboard.index', compact(
            'user', 'daysLeft', 'expiryDate',
            'dailySoldQty', 'dailyRevenue',
            'totalSalesCount', 'totalProducts',
            'lowStockProducts', 'lowStockCount',
            'expiringItems', 'expiringCount',
            'salesTrend',
            'helpDeskTickets', 'openTicketsCount',
            'members', 'userCategories'
        ));
    }
}
