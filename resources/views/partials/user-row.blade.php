<div class="user-card">

    <!-- AVATAR + NAME + EMAIL -->
    <div class="card-header-area">
        <div class="avatar-circle">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>

        <div>
            <div style="font-size:18px; font-weight:700; color:#333;">
                {{ $user->name }}
            </div>

            <div style="font-size:14px; color:#666;">
                {{ $user->email }}
            </div>
        </div>
    </div>

    <!-- BIO -->
    <div style="margin-top: 12px; font-size:14px; color:#555;">
        @isset($user->bio)
            @empty($user->bio)
                <p><em style="color:#888;">No bio yet</em></p>
            @else
                <p>{{ $user->bio }}</p>
            @endempty
        @else
            <p><em style="color:#888;">No bio available</em></p>
        @endisset
    </div>

    <!-- STATUS + BUTTONS -->
    <div style="margin-top: 14px; display:flex; align-items:center; gap:10px; flex-wrap: wrap;">

        <!-- STATUS BADGE -->
        @if($user->active)
            <span class="status-badge status-active">Active</span>
        @else
            <span class="status-badge status-inactive">Inactive</span>
        @endif

        <!-- VIEW PROFILE BUTTON -->
    <a href="{{ route('users.show', $user->id) }}">
        <button class="pink-btn">View</button>
    </a>


        <!-- MESSAGE BUTTON (JS ALERT) -->
        <button class="grey-btn" onclick="alert('Messaging is disabled for this demo.')">
            Message
        </button>

    </div>

</div>
