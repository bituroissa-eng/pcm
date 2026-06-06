@extends('layouts.pcm')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Overview of your system, ' . Auth::user()->name)

@section('content')

<style>
    /* Prevent large numbers overflowing the stat cards */
    .stat-card .stat-value {
        max-width: 160px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        display: block;
    }
    @media (max-width: 640px) {
        .stat-card .stat-value { max-width: 110px; font-size: 18px; }
    }
</style>

{{-- Expiry Warning Banner --}}
@if($daysLeft <= 5 && $daysLeft > 0)
<div class="expiry-banner mb-6">
    <div>
        <h3>⚠ System License Expiring Soon</h3>
        <p>Only {{ $daysLeft }} day{{ $daysLeft == 1 ? '' : 's' }} remaining. Contact your administrator to renew the license before {{ $expiryDate->format('F j, Y') }}.</p>
    </div>
    <span class="badge badge-danger" style="font-size:20px;padding:10px 20px;">{{ $daysLeft }}d</span>
</div>
@elseif($daysLeft <= 0)
<div class="expiry-banner mb-6" style="border-color:rgba(239,68,68,.6);">
    <div>
        <h3>🚫 System License Has Expired</h3>
        <p>Non-admin users cannot log in. Please renew the license immediately to restore full access.</p>
    </div>
</div>
@endif

<h3 style="font-size: 14px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-secondary); margin-bottom: 12px;">📊 Web Summaries</h3>
<div class="stats-grid mb-6">
    <div class="stat-card">
        <div class="stat-icon blue">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
        </div>
        <div>
            <div class="stat-label">Total Products</div>
            <div class="stat-value">{{ number_format($totalProducts) }}</div>
            <div class="stat-sub">Active items in catalog</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon purple" style="background:rgba(147, 51, 234, 0.15); color:#a855f7;">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        </div>
        <div>
            <div class="stat-label">Total Transactions</div>
            <div class="stat-value">{{ number_format($totalSalesCount) }}</div>
            <div class="stat-sub">All-time sales recorded</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon purple" style="background:rgba(6, 182, 212, 0.15); color:#06b6d4;">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
        </div>
        <div>
            <div class="stat-label">Daily Units Sold</div>
            <div class="stat-value">{{ number_format($dailySoldQty) }}</div>
            <div class="stat-sub">{{ today()->format('D, M j') }}</div>
        </div>
    </div>

    @if(in_array($user->role, ['super-admin','manager']))
    <div class="stat-card">
        <div class="stat-icon green">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div>
            <div class="stat-label">Today's Revenue</div>
            <div class="stat-value" style="font-size:22px;">Tsh {{ number_format($dailyRevenue, 0) }}</div>
            <div class="stat-sub">From sales today</div>
        </div>
    </div>
    @endif
</div>

<h3 style="font-size: 14px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-secondary); margin-bottom: 12px;">📊 Statistical Summary & Trends</h3>
<div class="statistical-grid-container mb-6">
    <style>
        .statistical-grid-container {
            display: grid;
            grid-template-columns: 1fr 1.6fr;
            gap: 16px;
        }
        .stack-cards {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        @media(max-width: 900px) {
            .statistical-grid-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <div class="stack-cards">
        <div class="stat-card" style="cursor:pointer;" onclick="document.getElementById('lowStockModal').style.display='flex'">
            <div class="stat-icon amber">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <div>
                <div class="stat-label">Low Stock Items</div>
                <div class="stat-value">{{ $lowStockCount }}</div>
                <div class="stat-sub">Quantity &lt; 5 units — click to view</div>
            </div>
        </div>

        <div class="stat-card" style="cursor:pointer;" onclick="document.getElementById('expiryModal').style.display='flex'">
            <div class="stat-icon red">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <div class="stat-label">Expiring Soon</div>
                <div class="stat-value">{{ $expiringCount }}</div>
                <div class="stat-sub">Within 5 days — click to view</div>
            </div>
        </div>
    </div>

    <div class="stat-card" style="flex-direction:column;align-items:stretch;justify-content:space-between;height:100%;">
        <div class="flex-between mb-4" style="gap:16px;">
            <div class="flex-gap" style="align-items:center;">
                <div class="stat-icon blue" style="width:40px;height:40px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3v18h18M7 17V9m5 8V5m5 12v-6"/></svg>
                </div>
                <div>
                    <div class="stat-label">Weekly Sales Trend</div>
                    <div class="stat-value" style="font-size:16px;">Last 7 days revenue & units sold</div>
                </div>
            </div>
            <a href="{{ route('pos.reports') }}" class="btn btn-secondary btn-sm">View Full Report</a>
        </div>
        <div style="display:grid;grid-template-columns:repeat(7,1fr);gap:8px;align-items:end;height:140px;">
            @php $maxAmount = max(1, collect($salesTrend)->max('amount')); @endphp
            @foreach($salesTrend as $day)
            <div style="display:flex;flex-direction:column;align-items:center;gap:6px;height:100%;">
                <div style="font-size:10px;color:var(--text-muted);">Tsh {{ number_format($day['amount'],0) }}</div>
                <div style="flex:1;display:flex;align-items:flex-end;width:100%;">
                    <div style="width:100%;background:linear-gradient(180deg,#0ea5a4,#06b6d4);border-radius:6px 6px 0 0;height:{{ max(4, ($day['amount']/$maxAmount)*100) }}%;opacity:0.85;transition:opacity .2s;" title="{{ $day['date'] }}: Tsh {{ number_format($day['amount'],2) }}"></div>
                </div>
                <div style="font-size:11px;color:var(--text-secondary);font-weight:500;">{{ $day['label'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- ROLE-SPECIFIC CONTENT --}}
@if($user->role === 'super-admin')
    <div class="grid-2 mt-6">
        {{-- Recent Registered Members --}}
        <div class="card">
            <div class="flex-between mb-4">
                <div>
                    <div class="card-title">Recent Members</div>
                    <div class="card-subtitle">Latest active users on the system</div>
                </div>
                <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm">Manage Members</a>
            </div>
            <div class="table-wrap">
                <table class="pcm-table">
                    <thead><tr><th>Name</th><th>Username</th><th>Role</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse($members->take(5) as $member)
                        <tr>
                            <td><strong>{{ $member->name }}</strong></td>
                            <td><code style="background:rgba(255,255,255,.06);padding:2px 7px;border-radius:6px;font-size:12px;">{{ $member->username }}</code></td>
                            <td><span class="badge {{ $member->role === 'super-admin' ? 'badge-purple' : ($member->role === 'manager' ? 'badge-info' : 'badge-gray') }}">{{ $member->role }}</span></td>
                            <td><span class="badge {{ $member->status === 'active' ? 'badge-success' : 'badge-danger' }}">{{ $member->status }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" style="text-align:center;color:var(--text-muted);padding:20px;">No members yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Help Desk Open Tickets --}}
        <div class="card">
            <div class="flex-between mb-4">
                <div>
                    <div class="card-title">Support Tickets</div>
                    <div class="card-subtitle">Pending requests requiring assistance</div>
                </div>
                <a href="{{ route('helpdesk.index') }}" class="btn btn-secondary btn-sm">Open Help Desk</a>
            </div>
            <div style="display:flex;flex-direction:column;gap:12px; max-height:280px; overflow-y:auto;">
            @forelse($helpDeskTickets->where('status', 'open')->take(4) as $ticket)
                <div style="background:rgba(255,255,255,.03);border:1px solid var(--border);border-left:4px solid var(--warning);border-radius:12px;padding:12px;">
                    <div class="flex-between">
                        <strong>{{ $ticket->subject }}</strong>
                        <span style="font-size:11px;color:var(--text-muted);">{{ $ticket->created_at->diffForHumans() }}</span>
                    </div>
                    <p style="font-size:12px;color:var(--text-secondary);margin-top:4px;">by {{ $ticket->user->name }} · {{ Str::limit($ticket->message, 80) }}</p>
                </div>
            @empty
                <p style="color:var(--text-muted);text-align:center;padding:20px;font-size:13px;">No open tickets. Good job!</p>
            @endforelse
            </div>
        </div>
    </div>

@elseif($user->role === 'manager')
    {{-- MANAGER DASHBOARD SUMMARY --}}
    <div class="card mb-6">
        <div class="card-title">Quick Actions</div>
        <div class="card-subtitle">Manage your inventory, team, and purchasing operations</div>
        <div style="display:flex;flex-wrap:wrap;gap:12px;margin-top:8px;">
            <a href="{{ route('products.index') }}" class="btn btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Add Products
            </a>
            <a href="{{ route('purchases.index') }}" class="btn btn-secondary">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4m1.6 8L5 6M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                New Purchase Order
            </a>
            <button type="button" class="btn btn-secondary" onclick="document.getElementById('teamRegisterModal').style.display='flex'">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 14a3 3 0 00-6 0m3-8a3 3 0 110 6m0 0v1m0-1v-1M12 8v10m-4 4h8"/></svg>
                Register Team Member
            </button>
            <a href="{{ route('pos.index') }}" class="btn btn-secondary">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4m1.6 8L5 6M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4z"/></svg>
                Open POS
            </a>
            <a href="{{ route('pos.reports') }}" class="btn btn-secondary">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3v18h18M7 16l3-5 4 6 3-8"/></svg>
                View Sales Reports
            </a>
        </div>
    </div>

    @if($lowStockCount > 0)
    <div class="card mb-6" style="border-color:rgba(245,158,11,.25);">
        <div class="flex-between mb-4">
            <div>
                <div class="card-title" style="color:var(--warning);">⚠ Low Stock Alert</div>
                <div class="card-subtitle">{{ $lowStockCount }} product(s) have fewer than 5 units remaining</div>
            </div>
            <a href="{{ route('purchases.index') }}" class="btn btn-primary btn-sm">Restock Now</a>
        </div>
        <div class="table-wrap">
            <table class="pcm-table">
                <thead><tr><th>SKU</th><th>Product</th><th>Category</th><th>Stock</th></tr></thead>
                <tbody>
                @foreach($lowStockProducts as $prod)
                <tr>
                    <td><code style="font-size:11px;">{{ $prod->sku }}</code></td>
                    <td><strong>{{ $prod->name }}</strong></td>
                    <td>{{ $prod->category->name ?? '—' }}</td>
                    <td><span class="badge badge-danger">{{ $prod->quantity }}</span></td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

@else
    {{-- CASHIER / SALESMAN DASHBOARD --}}
    <div class="grid-2">
        <div class="card">
            <div class="card-title">Low Stock Items</div>
            <div class="card-subtitle">Products with fewer than 5 units</div>
            <div class="table-wrap">
                <table class="pcm-table">
                    <thead><tr><th>Product</th><th>SKU</th><th>Qty</th></tr></thead>
                    <tbody>
                    @forelse($lowStockProducts as $prod)
                        <tr>
                            <td>{{ $prod->name }}</td>
                            <td><code style="font-size:11px;">{{ $prod->sku }}</code></td>
                            <td><span class="badge badge-danger">{{ $prod->quantity }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="3" style="text-align:center;color:var(--text-muted);padding:20px;">All products well-stocked!</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card">
            <div class="card-title">My Recent Tickets</div>
            <div class="card-subtitle">Your help desk submissions</div>
            @forelse($helpDeskTickets->take(5) as $ticket)
                <div style="border-bottom:1px solid var(--border);padding:10px 0;">
                    <div class="flex-between">
                        <strong style="font-size:13px;">{{ $ticket->subject }}</strong>
                        <span class="badge {{ $ticket->status === 'open' ? 'badge-warning' : 'badge-success' }}">{{ $ticket->status }}</span>
                    </div>
                    @if($ticket->reply_message)
                        <p style="font-size:12px;color:#86efac;margin-top:4px;">Reply: {{ $ticket->reply_message }}</p>
                    @endif
                </div>
            @empty
                <p style="color:var(--text-muted);font-size:13px;padding:10px 0;">No tickets submitted yet.</p>
            @endforelse
            <a href="{{ route('helpdesk.create') }}" class="btn btn-secondary btn-sm mt-4">Submit New Ticket</a>
        </div>
    </div>
@endif

{{-- LOW STOCK MODAL --}}
{{-- TEAM REGISTRATION MODAL (Quick Action) --}}
<div id="teamRegisterModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.7);z-index:200;align-items:center;justify-content:center;padding:20px;">
    <div style="background:#1a1a2e;border:1px solid var(--border);border-radius:12px;padding:20px;width:100%;max-width:520px;">
        <div class="flex-between mb-4">
            <h3>Register Team Member</h3>
            <button onclick="document.getElementById('teamRegisterModal').style.display='none'" class="btn btn-secondary btn-xs">✕</button>
        </div>
        <form action="{{ route('manager.team.store') }}" method="POST">
            @csrf
            <div class="form-group"><label class="form-label">Full Name</label><input type="text" name="name" class="form-control" required></div>
            <div class="form-group"><label class="form-label">Username</label><input type="text" name="username" class="form-control" required></div>
            <div class="form-group"><label class="form-label">Email (Optional)</label><input type="email" name="email" class="form-control"></div>
            <div class="form-group"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
            <div class="form-group">
                <label class="form-label">User Category</label>
                <select name="user_category_id" class="form-control" required>
                    <option value="">Select a category</option>
                    @foreach($userCategories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }} ({{ $cat->role }})</option>
                    @endforeach
                </select>
            </div>
            <div style="display:flex;gap:8px;margin-top:10px;">
                <button type="submit" class="btn btn-primary" style="flex:1;">Register</button>
                <button type="button" onclick="document.getElementById('teamRegisterModal').style.display='none'" class="btn btn-secondary" style="flex:1;">Cancel</button>
            </div>
        </form>
    </div>
</div>
<div id="lowStockModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.7);z-index:200;align-items:center;justify-content:center;padding:20px;">
    <div style="background:#1a1a2e;border:1px solid var(--border);border-radius:20px;padding:28px;width:100%;max-width:500px;max-height:80vh;overflow-y:auto;">
        <div class="flex-between mb-4">
            <h3 style="color:var(--warning);">⚠ Low Stock Products</h3>
            <button onclick="document.getElementById('lowStockModal').style.display='none'" class="btn btn-secondary btn-xs">✕</button>
        </div>
        <table class="pcm-table">
            <thead><tr><th>Product</th><th>SKU</th><th>Qty</th></tr></thead>
            <tbody>
            @forelse($lowStockProducts as $prod)
                <tr>
                    <td>{{ $prod->name }}</td>
                    <td><code style="font-size:11px;">{{ $prod->sku }}</code></td>
                    <td><span class="badge badge-danger">{{ $prod->quantity }}</span></td>
                </tr>
            @empty
                <tr><td colspan="3" style="text-align:center;color:var(--text-muted);padding:20px;">All items are well-stocked!</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- EXPIRY MODAL --}}
<div id="expiryModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.7);z-index:200;align-items:center;justify-content:center;padding:20px;">
    <div style="background:#1a1a2e;border:1px solid var(--border);border-radius:20px;padding:28px;width:100%;max-width:500px;max-height:80vh;overflow-y:auto;">
        <div class="flex-between mb-4">
            <h3 style="color:var(--danger);">⏰ Products Expiring Soon</h3>
            <button onclick="document.getElementById('expiryModal').style.display='none'" class="btn btn-secondary btn-xs">✕</button>
        </div>
        <table class="pcm-table">
            <thead><tr><th>Product</th><th>Expiry Date</th><th>Days Left</th></tr></thead>
            <tbody>
            @forelse($expiringItems as $item)
                @php $dl = now()->diffInDays($item->expiry_date, false); @endphp
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->expiry_date->format('M j, Y') }}</td>
                    <td><span class="badge {{ $dl <= 2 ? 'badge-danger' : 'badge-warning' }}">{{ $dl }}d</span></td>
                </tr>
            @empty
                <tr><td colspan="3" style="text-align:center;color:var(--text-muted);padding:20px;">No items expiring soon!</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@section('scripts')
<script>
window.addEventListener('DOMContentLoaded', () => {
    const urlParams = new URLSearchParams(window.location.search);
    const tab = urlParams.get('tab');
    if (tab) {
        const tabBtn = document.querySelector(`.tab-btn[onclick*="switchTab('tab-${tab}')"]`);
        if (tabBtn) {
            tabBtn.click();
        }
    }
});
</script>
@endsection
