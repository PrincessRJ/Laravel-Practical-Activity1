<?php

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function(){ return redirect()->route('users.index'); });

Route::get('/users', function() {
    $users = collect([
        (object)[ 'id' => 1, 'name' => 'Ryyyyy', 'email' => 'ena@gmail.com', 'bio' => 'Loves sleeping~', 'active' => true, 'birthdate' => '2000-11-24' ],
        (object)[ 'id' => 2, 'name' => 'Akemi Yuki', 'email' => 'akemiyukii@gmail.com', 'bio' => 'Playing nonstop', 'active' => false ],
        (object)[ 'id' => 3, 'name' => 'Yukina Reiii', 'email' => 'yukinareiii@gmail.com', 'active' => true, 'bio' => 'Singing on top!' ],
    ]);

    // convert to Collection that behaves like Eloquent collections (has isNotEmpty etc)
    return view('users.index', ['users' => $users]);
})->name('users.index');

Route::get('/users/{id}', function($id) {
    $all = collect([
        1 => (object)[ 'id' => 1, 'name' => 'Ryyyyy', 'email' => 'ena@gmail.com', 'bio' => 'Loves sleeping~', 'active' => true, 'birthdate' => '2000-11-24' ],
        2 => (object)[ 'id' => 2, 'name' => 'Akemi Yuki', 'email' => 'akemiyukii@gmail.com', 'bio' => 'Playing nonstop', 'active' => false ],
        3 => (object)[ 'id' => 3, 'Yukina Reiii', 'email' => 'yukinareiii@gmail.com', 'active' => true, 'bio' => 'Singing on top!' ],
    ]);

    $user = $all[$id] ?? abort(404, 'User not found');

    return view('users.show', ['user' => $user]);
})->name('users.show');