<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - TechLaptop</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-white min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-slate-900 border border-slate-800 rounded-2xl p-8 shadow-xl">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold">Daftar Pelanggan Baru</h1>
            <p class="text-slate-400 text-sm mt-1">Buat akun untuk memesan laptop pilihan Anda</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-500/10 border border-red-500/50 text-red-400 text-sm p-3 rounded-lg mb-4">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm text-slate-300 mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-indigo-500"
                    placeholder="Masukkan nama lengkap">
            </div>
            <div>
                <label class="block text-sm text-slate-300 mb-1">Alamat Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-indigo-500"
                    placeholder="nama@email.com">
            </div>
            <div>
                <label class="block text-sm text-slate-300 mb-1">Kata Sandi</label>
                <input type="password" name="password" required
                    class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-indigo-500"
                    placeholder="Minimal 6 karakter">
            </div>
            <div>
                <label class="block text-sm text-slate-300 mb-1">Konfirmasi Kata Sandi</label>
                <input type="password" name="password_confirmation" required
                    class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-indigo-500"
                    placeholder="Ulangi kata sandi">
            </div>
            <button type="submit"
                class="w-full bg-indigo-600 hover:bg-indigo-500 font-semibold py-2.5 rounded-lg transition">
                Daftar & Masuk →
            </button>
        </form>

        <div class="mt-6 text-center text-sm text-slate-400">
            Sudah punya akun? <a href="{{ route('login') }}" class="text-indigo-400 hover:underline">Login di sini</a>
        </div>
    </div>
</body>
</html>