@extends('layouts.pcm')

@section('title', 'My Profile')
@section('page_title', 'My Profile')
@section('page_subtitle', 'Manage your account information and security')

@section('content')
<div class="grid" style="grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 24px;">
    <!-- Profile Information Card -->
    <div class="card">
        <div class="card-header" style="margin-bottom: 20px;">
            <div>
                <div class="card-title">Profile Information</div>
                <div class="card-subtitle">Update your name and email address</div>
            </div>
        </div>
        @include('profile.partials.update-profile-information-form')
    </div>

    <!-- Change Password Card -->
    <div class="card">
        <div class="card-header" style="margin-bottom: 20px;">
            <div>
                <div class="card-title">Change Password</div>
                <div class="card-subtitle">Keep your account secure</div>
            </div>
        </div>
        @include('profile.partials.update-password-form')
    </div>
</div>

@endsection
