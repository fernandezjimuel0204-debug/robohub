<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RoboHub - Robotics Laboratory Inventory System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .btn { border: 1px solid #d1d5db; padding: 0.5rem 1rem; border-radius: 0.375rem; color: #374151; text-center: center; }
        .btn:hover { background-color: rgba(0,0,0,0.05); }
        .card { background-color: #fff; border-radius: 0.5rem; padding: 2rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .icon { color: #4b5563; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="container mx-auto px-4 py-16">
        <!-- Header -->
        <div class="text-center mb-16">
            <div class="flex items-center justify-center mb-6">
                <i class="fas fa-robot text-6xl icon"></i>
            </div>
            <h1 class="text-5xl font-bold text-gray-800 mb-4">RoboHub</h1>
            <p class="text-gray-500 text-xl">Robotics Laboratory Inventory Management System</p>
        </div>

        <!-- Login/Register Cards -->
        <div class="max-w-4xl mx-auto grid md:grid-cols-2 gap-8">
            <!-- Login Card -->
            <div class="card text-center">
                <div class="mb-6">
                    <i class="fas fa-sign-in-alt text-4xl icon mb-3"></i>
                    <h2 class="text-2xl font-bold text-gray-800">Login</h2>
                    <p class="text-gray-500 text-sm mt-2">Access your RoboHub account</p>
                </div>

                <a href="{{ route('login') }}" class="btn w-full">
                    <i class="fas fa-sign-in-alt mr-2"></i> Sign In
                </a>
            </div>

            <!-- Register Card -->
            <div class="card text-center">
                <div class="mb-6">
                    <i class="fas fa-user-plus text-4xl icon mb-3"></i>
                    <h2 class="text-2xl font-bold text-gray-800">Register</h2>
                    <p class="text-gray-500 text-sm mt-2">Create a new account</p>
                </div>

                <a href="{{ route('register') }}" class="btn w-full">
                    <i class="fas fa-user-plus mr-2"></i> Sign Up
                </a>
            </div>
        </div>

        <!-- Features -->
        <div class="max-w-6xl mx-auto mt-16 grid md:grid-cols-3 gap-6 text-gray-800">
            <div class="card text-center">
                <i class="fas fa-boxes text-4xl mb-3 icon"></i>
                <h3 class="text-xl font-bold mb-2">Inventory Tracking</h3>
                <p class="text-gray-500 text-sm">Real-time monitoring of robotics parts and equipment</p>
            </div>

            <div class="card text-center">
                <i class="fas fa-user-shield text-4xl mb-3 icon"></i>
                <h3 class="text-xl font-bold mb-2">Lab Monitoring</h3>
                <p class="text-gray-500 text-sm">Track student activities and laboratory usage</p>
            </div>

            <div class="card text-center">
                <i class="fas fa-chart-line text-4xl mb-3 icon"></i>
                <h3 class="text-xl font-bold mb-2">Analytics & Reports</h3>
                <p class="text-gray-500 text-sm">Comprehensive statistics and usage analytics</p>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center text-gray-500 mt-16 text-sm">
            <p>&copy; 2024 RoboHub. All rights reserved.</p>
            <p class="text-xs mt-2">Robotics Laboratory Management System</p>
        </div>
    </div>
</body>
</html>
