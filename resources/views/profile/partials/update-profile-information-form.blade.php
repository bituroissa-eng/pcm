<form method="post" action="{{ route('profile.update') }}">
    @csrf
    @method('patch')

    <div class="form-group" style="margin-bottom: 20px;">
        <label class="form-label" for="name">Full Name</label>
        <input id="name" name="name" type="text" class="form-control" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
        @if ($errors->has('name'))
            <p class="field-error" style="margin-top: 8px;">{{ $errors->first('name') }}</p>
        @endif
    </div>

    <div class="form-group" style="margin-bottom: 20px;">
        <label class="form-label" for="email">Email Address</label>
        <input id="email" type="email" class="form-control" value="{{ $user->email }}" disabled style="opacity: 0.6;">
        <p class="form-label" style="font-size: 12px; color: var(--text-muted); margin-top: 8px;">Email cannot be changed through this form</p>
    </div>

    <div style="display: flex; gap: 12px; margin-top: 24px;">
        <button type="submit" class="btn btn-primary">Save Changes</button>
        @if (session('status') === 'profile-updated')
            <span style="color: var(--success); display: flex; align-items: center; font-size: 14px;">
                ✓ Saved successfully
            </span>
        @endif
    </div>
</form>
