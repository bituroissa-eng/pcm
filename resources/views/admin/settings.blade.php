@extends('layouts.pcm')

@section('title', 'System Settings')
@section('page_title', 'System Settings')
@section('page_subtitle', 'Global configurations for the Inventory System')

@section('content')
<div class="card">
    <div class="card-title">System Settings</div>
    <div class="card-subtitle">Global configurations for the  Inventory System</div>
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if($user->role === 'super-admin')
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">System Name</label>
                    <input type="text" name="system_name" class="form-control" value="{{ config('app.name', \App\Models\SystemSetting::getValue('system_name', 'PCM')) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">System License Expiry (Days)</label>
                    <input type="number" name="system_expiry_days" class="form-control" value="{{ \App\Models\SystemSetting::getValue('system_expiry_days', 365) }}" required min="1">
                </div>
            </div>
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">System Logo</label>
                    <input type="file" name="system_logo" class="form-control" accept="image/*">
                    @if(\App\Models\SystemSetting::getValue('system_logo'))
                        <div style="margin-top:8px;"><img src="{{ \App\Models\SystemSetting::getValue('system_logo') }}" style="max-height:40px; border-radius:4px;"></div>
                    @endif
                </div>
                <div class="form-group">
                    <label class="form-label">System Favicon</label>
                    <input type="file" name="system_favicon" class="form-control">
                    @if(\App\Models\SystemSetting::getValue('system_favicon'))
                        <div style="margin-top:8px;"><img src="{{ \App\Models\SystemSetting::getValue('system_favicon') }}" style="max-height:24px;"></div>
                    @endif
                </div>
            </div>
        @else
            <div class="form-group">
                <label class="form-label">Receipt Footer Message</label>
                <textarea name="receipt_footer" class="form-control" rows="4" placeholder="Message printed at the bottom of customer receipts">{{ \App\Models\SystemSetting::getValue('receipt_footer', 'Thank you for shopping with us!') }}</textarea>
            </div>
            <div class="form-note" style="margin-bottom:18px;color:var(--text-secondary);font-size:13px;">
                Managers can update receipt text and thank-you note here. System configuration fields are reserved for Super Admin.
            </div>
        @endif
        @if($user->role === 'super-admin')
            <div style="margin-top:12px;">
                <label class="form-label">Receipt Footer (Thank you message)</label>
                <textarea name="receipt_footer" class="form-control" rows="3" placeholder="Message printed at the bottom of customer receipts">{{ \App\Models\SystemSetting::getValue('receipt_footer', 'Thank you for shopping with us!') }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="margin-top:10px;">Save Settings</button>
        @else
            <button type="submit" class="btn btn-primary" style="margin-top:10px;">Save Receipt Message</button>
        @endif
    </form>
</div>
@endsection
