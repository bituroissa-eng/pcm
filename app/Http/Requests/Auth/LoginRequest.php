<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Models\SystemSetting;
use Carbon\Carbon;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ];
    }

    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $login = $this->string('username');
        $credentials = ['password' => $this->string('password')];
        $remember = $this->boolean('remember');

        $authenticated = false;

        if (filter_var($login, FILTER_VALIDATE_EMAIL)) {
            $authenticated = Auth::attempt(array_merge($credentials, ['email' => $login]), $remember);
        }

        if (! $authenticated) {
            $authenticated = Auth::attempt(array_merge($credentials, ['username' => $login]), $remember);
        }

        if (! $authenticated) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'username' => trans('auth.failed'),
            ]);
        }

        $user = Auth::user();

        // Check if user account is active
        if ($user->status !== 'active') {
            Auth::logout();
            throw ValidationException::withMessages([
                'username' => 'Your account has been deactivated. Please contact the administrator.',
            ]);
        }

        // Check system expiry – block all non-super-admin users when expired
        if ($user->role !== 'super-admin') {
            try {
                $installedAt = Carbon::parse(SystemSetting::getValue('system_installed_at', now()->toDateString()));
                $expiryDays  = (int) SystemSetting::getValue('system_expiry_days', 365);
                $expiryDate  = $installedAt->copy()->addDays($expiryDays);
                $daysLeft    = (int) now()->diffInDays($expiryDate, false);

                if ($daysLeft <= 0) {
                    Auth::logout();
                    throw ValidationException::withMessages([
                        'username' => 'System license has expired. Only the Super-Admin can log in. Please contact your administrator.',
                    ]);
                }
            } catch (ValidationException $e) {
                throw $e;
            } catch (\Exception $e) {
                // If settings table is unreachable, allow login
            }
        }

        RateLimiter::clear($this->throttleKey());
    }

    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'username' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('username')).'|'.$this->ip());
    }
}
