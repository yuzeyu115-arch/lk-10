<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Todo List | Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-image: linear-gradient(rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.8)), url('/bg-khatarina.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            font-family: 'Inter', sans-serif;
            color: white;
        }

        @keyframes neonPulse {
            0%, 100% { text-shadow: 0 0 10px #ff2d95, 0 0 20px #ff2d95, 0 0 40px #ff2d95; }
            50% { text-shadow: 0 0 5px #ff2d95, 0 0 10px #ff2d95, 0 0 20px #ff2d95; }
        }
        .neon-title {
            animation: neonPulse 2s ease-in-out infinite;
            color: #ff2d95;
        }
        .neon-border {
            border: 1px solid rgba(255, 45, 149, 0.4);
            box-shadow: 0 0 10px rgba(255, 45, 149, 0.2), inset 0 0 10px rgba(255, 45, 149, 0.1);
        }
        .neon-border:hover {
            border-color: rgba(255, 45, 149, 0.6);
            box-shadow: 0 0 15px rgba(255, 45, 149, 0.25), inset 0 0 10px rgba(255, 45, 149, 0.08);
        }
        .nav-link {
            transition: all 0.3s ease;
        }
        .nav-link:hover, .nav-link.active {
            background: rgba(255, 45, 149, 0.15);
            color: #ff2d95;
            border-right: 3px solid #ff2d95;
        }
    </style>
</head>
<body class="min-h-screen flex">

<!-- Sidebar -->
<aside class="w-64 bg-black/80 backdrop-blur-md border-r border-pink-500/30 hidden md:flex flex-col">
    <div class="p-6 border-b border-pink-500/30">
        <h2 class="text-2xl font-bold neon-title text-center">Todo List</h2>
    </div>
    
    <div class="p-6 flex items-center gap-4 border-b border-pink-500/30">
        <div class="w-10 h-10 rounded-full bg-pink-500/20 flex items-center justify-center text-pink-400 border border-pink-500/50">
            <i class="fas fa-user"></i>
        </div>
        <div>
            <p class="font-semibold text-sm">{{ Auth::user()->name }}</p>
            <p class="text-xs text-pink-400">{{ Auth::user()->role ?? 'User' }}</p>
        </div>
    </div>

    <nav class="flex-1 py-4">
        <ul class="space-y-1">
            <li>
                <a href="/dashboard" class="nav-link active flex items-center gap-3 px-6 py-3 text-white/80">
                    <i class="fas fa-tachometer-alt w-5"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="/todo" class="nav-link flex items-center gap-3 px-6 py-3 text-white/80">
                    <i class="fas fa-list-check w-5"></i>
                    <span>My Todos</span>
                </a>
            </li>
            <li class="mt-auto">
                <a href="/logout" class="nav-link flex items-center gap-3 px-6 py-3 text-red-400 hover:text-red-300 hover:bg-red-500/10 hover:border-red-500">
                    <i class="fas fa-power-off w-5"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </nav>
</aside>

<!-- Main Content -->
<div class="flex-1 flex flex-col">
    <!-- Mobile Header -->
    <header class="md:hidden bg-black/80 backdrop-blur-md border-b border-pink-500/30 p-4 flex justify-between items-center">
        <h2 class="text-xl font-bold neon-title">Todo List</h2>
        <a href="/logout" class="text-red-400"><i class="fas fa-power-off"></i></a>
    </header>

    <!-- Content -->
    <main class="flex-1 p-6 md:p-10">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-3xl font-bold mb-8">Dashboard</h1>

            <div class="bg-black/60 backdrop-blur-md rounded-2xl neon-border overflow-hidden">
                <div class="border-b border-pink-500/30 bg-pink-500/10 p-6">
                    <h3 class="text-xl font-semibold text-pink-300">Selamat Datang, {{ Auth::user()->name }}!</h3>
                </div>
                <div class="p-6">
                    <p class="text-white/80 mb-6">Anda login sebagai <strong class="text-pink-400">{{ Auth::user()->role ?? 'User' }}</strong>.</p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <a href="/todo" class="block p-6 bg-pink-500/5 hover:bg-pink-500/10 border border-pink-500/20 rounded-xl transition-all hover:border-pink-500/50 group">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-full bg-pink-500/20 flex items-center justify-center text-pink-400 group-hover:scale-110 transition-transform">
                                    <i class="fas fa-list-check text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-lg text-white">Kelola Todo</h4>
                                    <p class="text-sm text-white/50">Lihat dan atur tugas harianmu</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

</body>
</html>
