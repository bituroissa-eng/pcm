<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\SystemSetting;
use Carbon\Carbon;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to access this page.');
        }

        $user = Auth::user();

        // Check if user is active
        if ($user->status !== 'active') {
            Auth::logout();
            return redirect()->route('login')->with('error', 'Your account has been deactivated. Contact the administrator.');
        }

        // Check system expiry for non-super-admins
        if ($user->role !== 'super-admin') {
            try {
                $installedAt = Carbon::parse(SystemSetting::getValue('system_installed_at', now()->toDateString()));
                $expiryDays  = (int) SystemSetting::getValue('system_expiry_days', 365);
                $expiryDate  = $installedAt->copy()->addDays($expiryDays);
                $daysLeft    = (int) now()->diffInDays($expiryDate, false);

                if ($daysLeft <= 0) {
                    Auth::logout();
                    return redirect()->route('login')->with('error', 'System license has expired. Only the Super-Admin can log in.');
                }
            } catch (\Exception $e) {
                // allow through if settings unreachable
            }
        }

        // Check role access
        if (!empty($roles)) {
            // roles may be passed as 'super-admin|manager' – split by pipe
            $allowed = [];
            foreach ($roles as $r) {
                foreach (explode('|', $r) as $single) {
                    $allowed[] = trim($single);
                }
            }
            if (!in_array($user->role, $allowed)) {
                return redirect()->route('dashboard')->with('error', 'You do not have permission to access this page.');
            }
        }

        return $next($request);
    }
}
