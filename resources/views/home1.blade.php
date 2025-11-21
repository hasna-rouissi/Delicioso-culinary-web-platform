@extends('layouts.app1')

@section('content')

@endsection
<!Doctype html>
<html lang="en" dir="ltr">
    <head>
        <meta charset="utf-8">
        <title> Admin</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">

        <link rel="stylesheet" href="cssfile/admin-panel.css">
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


    </head>
    <body>

        <div class="dashboard">
            <div class="sidebar">
                <header>Home: {{ Auth::user()->name }}</header>
                <ul>
                    <li><a href="#"><i class="fas fa-qrcode"></i> Dashboard</a></li>
                    <li><a href="{{ route('Admin_recipe') }}"><i class="fa-solid fa-utensils"></i> Recipes</a></li>
                    <li><a href="{{ route('admin_user') }}"><i class="fa-solid fa-user"></i> Users</a></li>
                    <li><a href="{{ route('events') }}"><i class="fas fa-calendar-week"></i> Events</a></li>
                    <li><a href="{{ route('about') }}"><i class="fas fa-question-circle"></i> About</a></li>
                    <li><a href="{{ route('home') }}"><i class="fa-solid fa-arrow-left"></i> Log out</a></li>
                </ul>
            </div>

            <div class="main-content">
                <div class="dashboard-header">
                    <h1>Dashboard</h1>
                </div>

                <div class="dashboard-stats">
                    <div class="stat-box">
                        <div class="stat-icon"><i class="fa-solid fa-utensils"></i></div>
                        <div class="stat-info">
                            <h2>Total Recipes</h2>
                            <p>{{ $totalRecipes }}</p>
                        </div>
                    </div>

                    <div class="stat-box">
                        <div class="stat-icon"><i class="fa-solid fa-user"></i></div>
                        <div class="stat-info">
                            <h2>Total Users</h2>
                            <p>{{ $totalUsers }}</p>
                        </div>
                    </div>

                    <div class="stat-box">
                        <div class="stat-icon"><i class="fas fa-calendar-week"></i></div>
                        <div class="stat-info">
                            <h2>Total Events</h2>
                            <p>{{ $totalEvents }}</p>
                        </div>
                    </div>

                    <!-- Add more statistics as needed -->

                </div>
<br><br>
<div id="myChartContainer">
                <!-- Add more sections or content as needed -->
                @include('chart')
</div>
            </div>
        </div>





    </body>
</html>

