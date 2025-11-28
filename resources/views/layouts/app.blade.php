<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'User Profiles')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Inter", sans-serif;
            color: #333;

            background: linear-gradient(135deg, #f2d7ff, #ffe7f3, #ffffff);
            background-attachment: fixed;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0; 
            left: 0;
            width: 100%; 
            height: 100%;
            pointer-events: none;
            opacity: 0.07;

            /* subtle noise texture */
            background-image: url("data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEAAAAAQCAYAAAAf8/9hAAAABHNCSVQICAgIfAhkiAAAAAlwSFlzAAAN1wAADdcBQiibeAAAABl0RVh0U29mdHdhcmUAcGFpbnQubmV0IDQuMi42qefiJQAAAF9JREFUaIHtzrENgDAQBcGvczFhB5HMmzV3qwYpHIJO/DHjZvVLP150Tu9mZgAwIEAIAQIYIGCQgQaQEAIGJAQIgQgQwIECACACB6k1RkNAAvwKeYPY3VnzlckhNTcgHjEIAQJAgwFGqfhAQAt4dUSh+8gEJAAAAAElFTkSuQmCC");
        }

        .app {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 230px;
            padding: 30px 20px;
            border-right: 1px solid #e7e7e7;
            background: #fafafa;
        }

        .sidebar h2 {
            font-size: 22px;
            margin-bottom: 18px;
            font-weight: 700;
            color: #444;
        }

        .sidebar a {
            display: block;
            text-decoration: none;
            color: #333;
            padding: 6px 4px;
            margin: 6px 0;
            border-radius: 6px;
            font-weight: 500;
            transition: 0.2s;
        }

        .sidebar a:hover {
            background: #ffe4f2;
            color: #c6007f;
        }

        .content {
            flex: 1;
            padding: 40px 60px;
        }

        h1 {
            margin-top: 0;
            font-size: 38px;
            font-weight: 800;
            text-align: center;
            color: #2c2c2c;
            margin-bottom: 35px;
            letter-spacing: -0.5px;
        }

        .info-banner {
            background: #dff6ff;
            padding: 14px 18px;
            border: 1px solid #bfe9ff;
            border-radius: 8px;
            font-size: 15px;
            margin-bottom: 25px;
        }

        .options-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }

        .search-box {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .search-input {
            width: 100%;
            padding: 10px 14px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 15px;
        }

        .toggle-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .toggle-switch {
            width: 32px;
            height: 18px;
            background: #ccc;
            border-radius: 20px;
            position: relative;
            cursor: pointer;
            transition: 0.25s;
        }

        .toggle-switch::after {
            content: "";
            width: 14px;
            height: 14px;
            background: #fff;
            border-radius: 50%;
            position: absolute;
            top: 2px;
            left: 2px;
            transition: 0.25s;
            box-shadow: 0 1px 4px rgba(0,0,0,0.2);
        }

        .toggle-switch.active {
            background: #ff63b4;
        }

        .toggle-switch.active::after {
            left: 16px;
        }

        .pink-btn {
            padding: 10px 18px;
            background: linear-gradient(135deg, #ff4f98, #d6006e);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.25s;
            box-shadow: 0 4px 12px rgba(255, 0, 140, 0.25);
        }

        .pink-btn:hover {
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 6px 18px rgba(255, 0, 160, 0.35);
        }

        .grey-btn {
            padding: 7px 14px;
            background: #f2f2f2;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 13px;
            cursor: pointer;
        }


        .user-list.grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .user-list.list {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .user-card {
            background: white;
            border: 1px solid #ececec;
            border-radius: 10px;
            padding: 20px;
            transition: 0.25s;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }

        .user-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 14px rgba(0,0,0,0.1);
        }

        .card-header-area {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar-circle {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #ff9ac6;
            color: white;
            font-weight: 700;
            font-size: 17px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .status-badge {
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            color: white;
        }

        .status-active {
            background: #2e9b52;
        }

        .status-inactive {
            background: #888;
        }

        footer {
            margin-top: 40px;
            text-align: center;
            font-size: 14px;
            color: #777;
        }

    </style>
</head>

<body>
<div class="app">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        @section('sidebar')
        <h2>User Profile</h2>
        <a href="#">Home</a>
        <a href="{{ route('users.index') }}">Users</a>
        @show
    </aside>

    <!-- MAIN CONTENT -->
    <main class="content">
        @yield('content')

        <footer>
            © 2025 MyApp — built among the stars ✦
        </footer>
    </main>

</div>

@stack('scripts')

</body>
</html>
