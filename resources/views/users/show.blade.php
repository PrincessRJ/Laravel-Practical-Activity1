@extends('layouts.app')

@section('title', 'Profile: ' . $user->name)

@section('content')

<!-- SUCCESS ALERT (class-based component) -->
<x-alert type="success" message="User loaded successfully!">
    Viewing {{ $user->name }}'s profile.
</x-alert>

<!-- PROFILE CARD -->
<div class="user-card" style="max-width: 600px; margin: 0 auto;">

    <!-- AVATAR + NAME + EMAIL -->
    <div class="card-header-area">
        <div class="avatar-circle">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>

        <div>
            <div style="font-size:22px; font-weight:800; color:#333;">
                {{ $user->name }}
            </div>
            <div style="font-size:15px; color:#666;">
                {{ $user->email }}
            </div>
        </div>
    </div>

    <hr style="margin: 18px 0; border: none; border-top: 1px solid #eee;">

    <!-- STATUS BADGE -->
    <div style="margin-bottom: 12px;">
        @if($user->active)
            <span class="status-badge status-active">Active</span>
        @else
            <span class="status-badge status-inactive">Inactive</span>
        @endif
    </div>

    <!-- BIO SECTION -->
    <div style="margin-bottom: 14px;">
        <h3 style="margin-bottom:6px; font-size:18px; color:#b40f6b;">Bio</h3>

        @isset($user->bio)
            @empty($user->bio)
                <p style="color:#777;"><em>No bio yet.</em></p>
            @else
                <p style="font-size:15px; color:#444;">{{ $user->bio }}</p>
            @endempty
        @else
            <p style="color:#777;"><em>No bio available.</em></p>
        @endisset
    </div>

    <!-- OPTIONAL EXTRA CREDIT: ACCOUNT AGE -->
    @php
        $joined = $user->created_at ?? null;
        $years = $joined ? $joined->diffInYears(now()) : null;
    @endphp

    @if($years)
        <p style="margin-bottom: 14px; font-size:14px;">
            Account Age: <strong>{{ $years }} year(s)</strong>
        </p>
    @endif

    <!-- OPTIONAL EXTRA CREDIT: RAW HTML BADGE -->
    @php
        $htmlBadge = $user->active
            ? '<span class="status-badge status-active">Verified Active</span>'
            : '<span class="status-badge status-inactive">Not Verified</span>';
    @endphp

    <p>{!! $htmlBadge !!}</p>

    <hr style="margin: 18px 0; border: none; border-top: 1px solid #eee;">

    <!-- DYNAMIC COMPONENT -->
    @php
        $componentType = $user->active ? 'alert' : 'button';
    @endphp

    <x-dynamic-component :component="$componentType" type="info">
        {{ $user->name }} is {{ $user->active ? 'active' : 'inactive' }}.
    </x-dynamic-component>

    <!-- BACK BUTTON -->
    <div style="margin-top: 18px;">
        <a href="{{ route('users.index') }}">
            <button class="pink-btn">Back to List</button>
        </a>
    </div>

</div>

@endsection
