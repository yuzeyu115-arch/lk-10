<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Todo List | Login</title>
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
        .btn-neon {
            background: linear-gradient(135deg, #ff2d95, #c2185b);
            box-shadow: 0 0 15px rgba(255, 45, 149, 0.4);
            transition: all 0.3s ease;
        }
        .btn-neon:hover {
            box-shadow: 0 0 25px rgba(255, 45, 149, 0.6), 0 0 50px rgba(255, 45, 149, 0.3);
            transform: translateY(-2px);
        }
        .input-neon:focus {
            border-color: #ff2d95;
            box-shadow: 0 0 10px rgba(255, 45, 149, 0.3), 0 0 20px rgba(255, 45, 149, 0.1);
            outline: none;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center">
<div class="w-full max-w-md p-6">
    <div class="text-center mb-8">
        <h1 class="text-4xl font-bold mb-2 neon-title">Todo List</h1>
        <p class="text-pink-300/70 text-sm">Sign in to start your session</p>
    </div>

    <div class="bg-black/60 backdrop-blur-md rounded-2xl p-8 neon-border">
        @if (session('failed'))
            <div class="bg-red-500/10 border border-red-500/50 text-red-400 px-4 py-3 rounded-xl mb-6 text-sm">
                {{ session('failed') }}
            </div>
        @endif

        <form action="/login" method="post" class="space-y-5">
            @csrf
            
            <div>
                @error('email')
                    <small class="text-red-400 block mb-1">{{ $message }}</small>
                @enderror
                <div class="relative">
                    <input type="email" name="email" class="w-full bg-black/40 border border-white/10 text-white placeholder-white/30 rounded-xl pl-12 pr-4 py-3 input-neon transition-all" placeholder="Email">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fas fa-envelope text-pink-400/70"></i>
                    </div>
                </div>
            </div>

            <div>
                @error('password')
                    <small class="text-red-400 block mb-1">{{ $message }}</small>
                @enderror
                <div class="relative">
                    <input type="password" name="password" id="password" class="w-full bg-black/40 border border-white/10 text-white placeholder-white/30 rounded-xl pl-12 pr-12 py-3 input-neon transition-all" placeholder="Password">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fas fa-lock text-pink-400/70" id="password-lock"></i>
                    </div>
                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center cursor-pointer show-password hover:text-pink-400 transition-colors">
                        <i class="fas fa-eye text-white/50" id="password-eye"></i>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between pt-2">
                <label class="flex items-center gap-2 cursor-pointer group">
                    <input type="checkbox" id="remember" class="accent-pink-500 w-4 h-4 bg-black/40 border-white/10 rounded">
                    <span class="text-white/70 text-sm group-hover:text-white transition-colors">Remember Me</span>
                </label>
            </div>

            <button type="submit" class="w-full btn-neon text-white font-bold rounded-xl py-3 mt-4">
                Sign In
            </button>
        </form>
    </div>
</div>

<script>
    document.querySelector('.show-password').addEventListener('click', function() {
        const passwordInput = document.getElementById('password');
        const lockIcon = document.getElementById('password-lock');
        const eyeIcon = document.getElementById('password-eye');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            lockIcon.className = 'fas fa-unlock text-pink-400/70';
            eyeIcon.className = 'fas fa-eye-slash text-pink-400';
        } else {
            passwordInput.type = 'password';
            lockIcon.className = 'fas fa-lock text-pink-400/70';
            eyeIcon.className = 'fas fa-eye text-white/50';
        }
    });
</script>
</body>
</html>
