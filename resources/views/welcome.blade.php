<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT Metro Mandala Persada - HRIS Enterprise Portal</title>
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
            background-color: #0b0f19;
            color: #f3f4f6;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between">
    <!-- Navbar -->
    <header class="px-6 py-4 flex items-center justify-between border-b border-white/5">
        <div class="flex items-center space-x-3">
            <div class="h-9 w-9 rounded-xl bg-gradient-to-tr from-blue-600 to-indigo-600 flex items-center justify-center font-extrabold text-white">
                MMP
            </div>
            <span class="font-bold text-sm tracking-wide text-white">PT METRO MANDALA PERSADA</span>
        </div>
        <a href="/login" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl transition">
            Portal Karyawan
        </a>
    </header>

    <!-- Main -->
    <main class="flex-1 flex flex-col items-center justify-center text-center px-4 max-w-4xl mx-auto space-y-6">
        <h1 class="text-4xl md:text-6xl font-extrabold text-white tracking-tight leading-tight">
            Sistem HRIS Terintegrasi <br>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-indigo-400">PT Metro Mandala Persada</span>
        </h1>
        <p class="text-sm md:text-base text-slate-400 max-w-2xl">
            Kelola absensi kehadiran, pengajuan cuti, lembur, dan slip gaji secara mandiri dengan portal karyawan terpusat yang modern dan transparan.
        </p>
        <div class="flex items-center justify-center space-x-4 pt-4">
            <a href="/login" class="px-6 py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition text-xs shadow-lg shadow-blue-500/20">
                Masuk ke Portal
            </a>
            <a href="/admin/login" class="px-6 py-3.5 bg-slate-800 hover:bg-slate-700 text-white font-bold rounded-xl border border-white/5 transition text-xs">
                Admin Panel (Filament)
            </a>
        </div>
    </main>

    <!-- Footer -->
    <footer class="py-6 border-t border-white/5 text-center text-xs text-slate-500">
        &copy; {{ date('Y') }} PT Metro Mandala Persada. Hak Cipta Dilindungi Undang-Undang.
    </footer>
</body>
</html>
