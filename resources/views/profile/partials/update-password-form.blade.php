<form method="post" action="{{ route('password.update') }}">
    @csrf
    @method('put')

    <div class="form-group" style="margin-bottom: 20px;">
        <label class="form-label" for="update_password_current_password">Current Password</label>
        <input id="update_password_current_password" name="current_password" type="password" class="form-control" autocomplete="current-password">
        @if ($errors->updatePassword->has('current_password'))
            <p class="field-error" style="margin-top: 8px;">{{ $errors->updatePassword->first('current_password') }}</p>
        @endif
    </div>

    <div class="form-group" style="margin-bottom: 20px;">
        <label class="form-label" for="update_password_password">New Password</label>
        <input id="update_password_password" name="password" type="password" class="form-control" autocomplete="new-password">
        @if ($errors->updatePassword->has('password'))
            <p class="field-error" style="margin-top: 8px;">{{ $errors->updatePassword->first('password') }}</p>
        @endif
    </div>

    <div class="form-group" style="margin-bottom: 20px;">
        <label class="form-label" for="update_password_password_confirmation">Confirm Password</label>
        <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password">
        @if ($errors->updatePassword->has('password_confirmation'))
            <p class="field-error" style="margin-top: 8px;">{{ $errors->updatePassword->first('password_confirmation') }}</p>
        @endif
    </div>

    <div style="display: flex; gap: 12px; margin-top: 24px;">
        <button type="submit" class="btn btn-primary">Update Password</button>
        @if (session('status') === 'password-updated')
            <span style="color: var(--success); display: flex; align-items: center; font-size: 14px;">
                ✓ Password updated successfully
            </span>
        @endif
    </div>
</form>
