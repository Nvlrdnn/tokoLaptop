<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - TechLaptop Store</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <div class="p-8 border-b border-slate-200">
            <h1 class="text-2xl font-bold text-slate-900">Daftar Akun Baru</h1>
            <p class="text-slate-500 text-sm mt-1">Buat akun pelanggan untuk memesan laptop pilihan Anda.</p>
        </div>

        <div class="p-8">
            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 text-sm p-3 rounded-lg mb-5">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                        class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-800 focus:outline-none focus:border-red-700 focus:ring-1 focus:ring-red-700"
                        placeholder="Masukkan nama lengkap">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Alamat Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-800 focus:outline-none focus:border-red-700 focus:ring-1 focus:ring-red-700"
                        placeholder="Masukkan email">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Kata Sandi</label>
                    <input type="password" name="password" required
                        class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-800 focus:outline-none focus:border-red-700 focus:ring-1 focus:ring-red-700"
                        placeholder="Minimal 6 karakter">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Konfirmasi Kata Sandi</label>
                    <input type="password" name="password_confirmation" required
                        class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-800 focus:outline-none focus:border-red-700 focus:ring-1 focus:ring-red-700"
                        placeholder="Ulangi kata sandi">
                </div>
                <button type="submit"
                    class="w-full bg-red-700 hover:bg-red-800 text-white font-semibold py-2.5 rounded-lg transition">
                    Daftar
                </button>
            </form>

            <div class="mt-6 text-center text-sm text-slate-500">
                Sudah punya akun? <a href="{{ route('login') }}" class="text-red-700 font-semibold hover:underline">Login di sini</a>
            </div>
        </div>
    </div>
</body>
</html>