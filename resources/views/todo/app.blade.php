<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Todo List Khatarina</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-image: linear-gradient(rgba(0, 0, 0, 0.75), rgba(0, 0, 0, 0.75)), url('/bg-khatarina.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            font-family: 'Inter', sans-serif;
        }

        /* Neon pink glow animations */
        @keyframes neonPulse {
            0%, 100% { text-shadow: 0 0 10px #ff2d95, 0 0 20px #ff2d95, 0 0 40px #ff2d95, 0 0 80px #ff2d95; }
            50% { text-shadow: 0 0 5px #ff2d95, 0 0 10px #ff2d95, 0 0 20px #ff2d95, 0 0 40px #ff2d95; }
        }
        .neon-title {
            animation: neonPulse 2s ease-in-out infinite;
            color: #ff2d95;
        }
        .neon-border {
            border: 1px solid rgba(255, 45, 149, 0.3);
            box-shadow: 0 0 8px rgba(255, 45, 149, 0.15), inset 0 0 8px rgba(255, 45, 149, 0.05);
        }
        .neon-border:hover {
            border-color: rgba(255, 45, 149, 0.6);
            box-shadow: 0 0 15px rgba(255, 45, 149, 0.25), inset 0 0 10px rgba(255, 45, 149, 0.08);
        }
        .btn-neon {
            background: linear-gradient(135deg, #ff2d95, #c2185b);
            box-shadow: 0 0 15px rgba(255, 45, 149, 0.4);
            transition: all 0.3s ease;
        }
        .btn-neon:hover {
            box-shadow: 0 0 25px rgba(255, 45, 149, 0.6), 0 0 50px rgba(255, 45, 149, 0.3);
            transform: translateY(-1px);
        }
        .input-neon:focus {
            border-color: #ff2d95;
            box-shadow: 0 0 10px rgba(255, 45, 149, 0.3), 0 0 20px rgba(255, 45, 149, 0.1);
        }
        .card-item {
            transition: all 0.3s ease;
        }
        .card-item:hover {
            transform: translateX(4px);
        }
    </style>
</head>
<body class="min-h-screen">
<div class="container mx-auto p-6 max-w-2xl">
    <div class="text-center mb-8 pt-10">
        <h1 class="text-4xl font-bold mb-2 neon-title">Todo List Khatarina</h1>
        <p class="text-pink-300/70 text-sm">Kelola tugas harianmu dengan mudah</p>
    </div>

    @if (session('success'))
        <div class="bg-pink-500/10 border border-pink-400/40 text-pink-300 px-4 py-3 rounded-xl mb-4 backdrop-blur-md neon-border">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-500/10 border border-red-400/40 text-red-300 px-4 py-3 rounded-xl mb-4 backdrop-blur-md">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('todo.store') }}" method="POST" class="flex mb-6 gap-2">
        @csrf
        <input
            type="text"
            name="task"
            placeholder="Tambahkan tugas baru..."
            class="flex-1 bg-black/40 border border-white/10 text-white placeholder-white/30 rounded-xl px-4 py-3 focus:outline-none input-neon backdrop-blur-md"
        >
        <button
            type="submit"
            class="btn-neon text-white font-semibold rounded-xl px-6 py-3"
        >
            + Tambah
        </button>
    </form>

    <ul class="space-y-3">
        @forelse ($todos as $todo)
            <li class="flex items-center justify-between bg-black/40 backdrop-blur-md p-4 rounded-xl neon-border card-item">
                <div id="todo-view-{{ $todo->id }}" class="flex items-center justify-between w-full">
                    <span class="{{ $todo->is_done ? 'line-through text-gray-500' : 'text-white' }}">
                        {{ $todo->task }}
                    </span>
                    <div class="flex items-center gap-2">
                        @if (! $todo->is_done)
                            <form action="{{ route('todo.markDone', $todo->id) }}" method="POST" class="inline">
                                @csrf
                                <button
                                    type="submit"
                                    class="text-sm bg-pink-500/15 hover:bg-pink-500/30 border border-pink-400/40 text-pink-300 px-3 py-1 rounded-lg transition-all hover:shadow-[0_0_10px_rgba(255,45,149,0.3)]"
                                >
                                    Selesai
                                </button>
                            </form>
                            <button
                                type="button"
                                onclick="toggleEdit({{ $todo->id }})"
                                class="text-sm bg-blue-500/15 hover:bg-blue-500/30 border border-blue-400/40 text-blue-300 px-3 py-1 rounded-lg transition-all hover:shadow-[0_0_10px_rgba(59,130,246,0.3)]"
                            >
                                Edit
                            </button>
                        @else
                            <span class="text-xs bg-gray-500/10 border border-gray-500/20 text-gray-500 px-3 py-1 rounded-lg">
                                Selesai
                            </span>
                        @endif
                        <form action="{{ route('todo.destroy', $todo->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                            @csrf
                            @method('DELETE')
                            <button
                                type="submit"
                                class="text-sm bg-red-500/15 hover:bg-red-500/30 border border-red-400/40 text-red-300 px-3 py-1 rounded-lg transition-all hover:shadow-[0_0_10px_rgba(239,68,68,0.3)]"
                            >
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Hidden Edit Form -->
                <form id="todo-edit-{{ $todo->id }}" action="{{ route('todo.update', $todo->id) }}" method="POST" class="hidden w-full flex gap-2 items-center">
                    @csrf
                    @method('PUT')
                    <input
                        type="text"
                        name="task"
                        value="{{ $todo->task }}"
                        class="flex-1 bg-black/60 border border-white/10 text-white rounded-lg px-3 py-1 focus:outline-none input-neon"
                        required
                    >
                    <button
                        type="submit"
                        class="text-sm bg-green-500/20 hover:bg-green-500/40 border border-green-400/40 text-green-300 px-3 py-1 rounded-lg transition-all"
                    >
                        Simpan
                    </button>
                    <button
                        type="button"
                        onclick="toggleEdit({{ $todo->id }})"
                        class="text-sm bg-gray-500/20 hover:bg-gray-500/40 border border-gray-400/40 text-gray-300 px-3 py-1 rounded-lg transition-all"
                    >
                        Batal
                    </button>
                </form>
            </li>
        @empty
            <li class="text-center text-white/30 py-12 bg-black/40 backdrop-blur-md rounded-xl border border-white/10">
                <div class="text-5xl mb-3">📝</div>
                <p>Belum ada tugas. Tambahkan tugas pertamamu!</p>
            </li>
        @endforelse
    </ul>
</div>

<script>
    function toggleEdit(id) {
        const viewDiv = document.getElementById(`todo-view-${id}`);
        const editForm = document.getElementById(`todo-edit-${id}`);
        if (viewDiv.classList.contains('hidden')) {
            viewDiv.classList.remove('hidden');
            editForm.classList.add('hidden');
        } else {
            viewDiv.classList.add('hidden');
            editForm.classList.remove('hidden');
        }
    }
</script>
</body>
</html>
