@extends('layouts.app')

@section('title', 'Users')

@section('content')

<h1>Users</h1>

<!-- INFO BANNER -->
<div class="info-banner">
    Looking for someone? Use the search below to filter users instantly.
</div>

<!-- SEARCH / TOGGLE / CREATE BUTTON -->
<div class="options-row">

    <!-- SEARCH BAR -->
    <div class="search-box">
        <input 
            type="text" 
            id="searchInput" 
            class="search-input" 
            placeholder="Search users by name, email, or bio..."
        >
    </div>

    <!-- GRID/LIST TOGGLE -->
    <div class="toggle-wrapper">
        <span style="font-size:14px; color:#666;">Grid</span>
        <div id="toggleSwitch" class="toggle-switch"></div>
        <span style="font-size:14px; color:#666;">List</span>
    </div>

    <!-- CREATE USER BUTTON -->
    <div>
        <x-button class="pink-btn">Create New</x-button>
    </div>

</div>

<!-- USER COUNT -->
<p style="margin-bottom: 12px; font-size:15px; color:#777;">
    Found: <span id="userCount">{{ count($users) }}</span>
</p>

<!-- USER GRID/LIST -->
<div id="userList" class="user-list grid">
    @each('partials.user-row', $users, 'user', 'partials.no-users')
</div>

@endsection


@push('scripts')
<script>
document.getElementById('searchInput').addEventListener('input', function () {
    let filter = this.value.toLowerCase();
    let userCards = document.querySelectorAll('.user-card');
    let count = 0;

    userCards.forEach(card => {
        let textContent = card.innerText.toLowerCase();
        if (textContent.includes(filter)) {
            card.style.display = "block";
            count++;
        } else {
            card.style.display = "none";
        }
    });

    // Update found count
    document.getElementById('userCount').innerText = count;
});

document.getElementById('toggleSwitch').addEventListener('click', function () {
    const userList = document.getElementById('userList');
    this.classList.toggle("active");

    if (this.classList.contains("active")) {
        userList.classList.remove("grid");
        userList.classList.add("list");
    } else {
        userList.classList.remove("list");
        userList.classList.add("grid");
    }
});
</script>
@endpush
