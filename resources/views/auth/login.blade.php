<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - PT Metro Mandala Persada ESS</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body {
            background: radial-gradient(circle at 10% 20%, rgb(59, 149, 237) 0%, rgb(18, 56, 171) 90.1%);
        }
        .glass-panel {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md glass-panel p-8 rounded-3xl shadow-2xl">
        <div class="text-center mb-8">
            <div class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-600 text-white font-extrabold text-lg shadow-lg mb-4">
                MMP
            </div>
            <h2 class="text-2xl font-extrabold text-slate-800">PT Metro Mandala Persada</h2>
            <p class="text-sm text-slate-500 mt-1">Layanan Mandiri Karyawan (ESS)</p>
        </div>

        <form action="/login" method="POST" class="space-y-5">
            @csrf

            @if($errors->any())
                <div class="p-3 bg-red-50 border border-red-100 rounded-xl text-xs text-red-600 font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-2">Email Perusahaan</label>
                <input type="email" name="email" required placeholder="name@company.com" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 transition text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-2">Kata Sandi</label>
                <input type="password" name="password" required placeholder="••••••••" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 transition text-sm">
            </div>

            <button type="submit" class="w-full py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl shadow-lg shadow-blue-500/20 hover:shadow-blue-500/30 transition text-sm">
                Masuk ke Portal
            </button>
        </form>

        <div class="mt-8 text-center border-t border-slate-200/50 pt-6">
            <span class="text-xs text-slate-400">Gunakan akun Anda yang terdaftar pada sistem HRD</span>
        </div>
    </div>
</body>
</html>