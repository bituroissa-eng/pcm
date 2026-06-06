<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UserCategory;
use App\Models\SystemSetting;
use App\Models\HelpDeskTicket;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    // Register user category (mapped to manager, cashier, sales-man)
    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|in:manager,cashier,sales-man',
        ]);

        UserCategory::create([
            'name' => $request->name,
            'role' => $request->role,
        ]);

        return back()->with('success', 'User category registered successfully!');
    }

    // Delete user category
    public function destroyCategory($id)
    {
        UserCategory::destroy($id);
        return back()->with('success', 'User category deleted successfully!');
    }

    // Register User (Managers & Admins only)
    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'nullable|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'role' => 'required|string|in:super-admin,manager',
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status' => 'active',
        ]);

        return back()->with('success', 'User created successfully!');
    }

    // Toggle user status (active/inactive)
    public function toggleUserStatus($id)
    {
        $user = User::findOrFail($id);
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot deactivate your own account!');
        }

        $user->status = $user->status === 'active' ? 'inactive' : 'active';
        $user->save();

        return back()->with('success', 'User status updated successfully!');
    }

    // Update system settings
    public function updateSettings(Request $request)
    {
        if (auth()->user()->role === 'super-admin') {
            $request->validate([
                'system_name' => 'required|string|max:255',
                'system_expiry_days' => 'required|integer|min:1',
                'system_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'system_favicon' => 'nullable|file|mimes:ico,png,jpg,gif|max:1024',
                'receipt_footer' => 'nullable|string|max:1000',
            ]);

            // Calculate current days left before saving new values
            $installedAt = \Carbon\Carbon::parse(SystemSetting::getValue('system_installed_at', now()->toDateString()));
            $expiryDays  = (int) SystemSetting::getValue('system_expiry_days', 365);
            $expiryDate  = $installedAt->copy()->addDays($expiryDays);
            $daysLeft    = (int) now()->diffInDays($expiryDate, false);

            SystemSetting::setValue('system_name', $request->system_name);
            SystemSetting::setValue('system_expiry_days', $request->system_expiry_days);

            // If the system was expired, reset the installation date to today to resume immediately
            if ($daysLeft <= 0) {
                SystemSetting::setValue('system_installed_at', now()->toDateString());
            }

            // Update runtime app name so views using config('app.name') reflect new system name
            try {
                config(['app.name' => $request->system_name]);
            } catch (\Exception $e) {
                // ignore
            }

            if ($request->hasFile('system_logo')) {
                $logo = $request->file('system_logo');
                $logoName = 'logo-' . time() . '.' . $logo->getClientOriginalExtension();
                $logo->move(public_path('uploads'), $logoName);
                SystemSetting::setValue('system_logo', '/uploads/' . $logoName);
            }

            if ($request->hasFile('system_favicon')) {
                $favicon = $request->file('system_favicon');
                $faviconName = 'favicon-' . time() . '.' . $favicon->getClientOriginalExtension();
                $favicon->move(public_path('uploads'), $faviconName);
                SystemSetting::setValue('system_favicon', '/uploads/' . $faviconName);
            }
        } else {
            $request->validate([
                'receipt_footer' => 'nullable|string|max:1000',
            ]);
        }

        // Save receipt footer text for printing on receipts
        SystemSetting::setValue('receipt_footer', $request->receipt_footer ?? '');

        return back()->with('success', 'System settings updated successfully!');
    }

    // Show separate Users management page
    public function users()
    {
        $user = auth()->user();
        $members = User::with('userCategory')->latest()->get();
        $userCategories = UserCategory::withCount('users')->get();

        return view('admin.users', compact('user', 'members', 'userCategories'));
    }

    // Show separate Help Desk page
    public function helpdesk()
    {
        $user = auth()->user();
        if ($user->role === 'super-admin') {
            $helpDeskTickets = HelpDeskTicket::with('user')->latest()->get();
        } else {
            $helpDeskTickets = HelpDeskTicket::with('user')->where('user_id', $user->id)->latest()->get();
        }
        return view('admin.helpdesk', compact('user', 'helpDeskTickets'));
    }

    // Show separate Settings page
    public function settings()
    {
        $user = auth()->user();
        return view('admin.settings', compact('user'));
    }

    // Reply to helpdesk ticket
    public function replyTicket(Request $request, $id)
    {
        $request->validate([
            'reply_message' => 'required|string',
        ]);

        $ticket = HelpDeskTicket::findOrFail($id);
        $ticket->reply_message = $request->reply_message;
        $ticket->status = 'replied';
        $ticket->replied_by = auth()->id();
        $ticket->save();

        return back()->with('success', 'Help desk ticket replied successfully!');
    }
}
