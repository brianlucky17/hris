<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Karyawan - PT Metro Mandala Persada</title>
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
        .glass-card {
            background: rgba(17, 24, 39, 0.7);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col font-sans">

    <!-- Header Navigation -->
    <header class="glass-card sticky top-0 z-50 px-6 py-4 flex items-center justify-between border-b border-white/5">
        <div class="flex items-center space-x-3">
            <div class="h-9 w-9 rounded-xl bg-gradient-to-tr from-blue-600 to-indigo-600 flex items-center justify-center font-extrabold text-white shadow-md shadow-blue-500/20">
                MMP
            </div>
            <span class="font-bold text-sm tracking-wide text-white">PT METRO MANDALA PERSADA</span>
        </div>
        <div class="flex items-center space-x-4">
            <span class="text-xs text-slate-400 font-medium">Masuk sebagai: <strong class="text-white">{{ $user->name }}</strong></span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="px-3 py-1.5 bg-red-600/20 hover:bg-red-600 text-red-400 hover:text-white rounded-lg text-xs font-semibold transition">
                    Keluar
                </button>
            </form>
        </div>
    </header>

    <div class="flex-1 max-w-7xl w-full mx-auto p-4 md:p-6 grid grid-cols-1 lg:grid-cols-4 gap-6">
        
        <!-- Sidebar Navigation & Profile -->
        <div class="lg:col-span-1 space-y-6">
            <div class="glass-card p-6 rounded-2xl text-center">
                <div class="h-16 w-16 mx-auto rounded-full bg-slate-800 flex items-center justify-center text-xl font-bold text-blue-400 mb-3 border border-slate-700">
                    {{ substr($user->name, 0, 2) }}
                </div>
                <h3 class="font-bold text-white">{{ $user->name }}</h3>
                <p class="text-xs text-slate-400 mt-0.5">{{ $employee->position ?? 'Staff' }}</p>
                <div class="mt-4 pt-4 border-t border-white/5 text-left space-y-2 text-xs text-slate-300">
                    <div><span class="text-slate-500">NIK:</span> {{ $employee->nik ?? $employee->employee_id_number ?? '-' }}</div>
                    <div><span class="text-slate-500">Divisi:</span> {{ $employee->department ?? '-' }}</div>
                    <div><span class="text-slate-500">Status:</span> {{ $employee->type ?? 'PKWTT' }}</div>
                </div>
            </div>

            <!-- Tabs Navigation -->
            <div class="glass-card p-2 rounded-2xl space-y-1">
                <button onclick="switchTab('overview')" id="tab-btn-overview" class="tab-btn w-full px-4 py-3 rounded-xl text-left text-xs font-semibold flex items-center space-x-3 transition bg-blue-600 text-white">
                    <span>🏠</span> <span>Overview</span>
                </button>
                <button onclick="switchTab('attendance')" id="tab-btn-attendance" class="tab-btn w-full px-4 py-3 rounded-xl text-left text-xs font-semibold flex items-center space-x-3 transition text-slate-400 hover:bg-white/5 hover:text-white">
                    <span>⏱️</span> <span>Kehadiran</span>
                </button>
                <button onclick="switchTab('leaves')" id="tab-btn-leaves" class="tab-btn w-full px-4 py-3 rounded-xl text-left text-xs font-semibold flex items-center space-x-3 transition text-slate-400 hover:bg-white/5 hover:text-white">
                    <span>📅</span> <span>Pengajuan Cuti</span>
                </button>
                <button onclick="switchTab('payslips')" id="tab-btn-payslips" class="tab-btn w-full px-4 py-3 rounded-xl text-left text-xs font-semibold flex items-center space-x-3 transition text-slate-400 hover:bg-white/5 hover:text-white">
                    <span>💵</span> <span>Slip Gaji</span>
                </button>
            </div>
        </div>

        <!-- Main Content Area -->
        <main class="lg:col-span-3 space-y-6">

            <!-- OVERVIEW TAB -->
            <div id="tab-content-overview" class="tab-pane space-y-6">
                <!-- Clock In/Out card -->
                <div class="glass-card p-8 rounded-3xl relative overflow-hidden">
                    <div class="absolute top-0 right-0 h-40 w-40 bg-blue-600/10 rounded-full blur-3xl"></div>
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                        <div>
                            <span class="px-2.5 py-1 bg-blue-500/10 text-blue-400 rounded-full text-[10px] font-bold tracking-wider uppercase">Portal Presensi</span>
                            <h2 class="text-2xl font-extrabold text-white mt-2">Selamat Datang di Portal Mandiri</h2>
                            <p class="text-xs text-slate-400 mt-1">Silakan lakukan pencatatan kehadiran harian Anda.</p>
                            
                            <div class="mt-6 flex items-baseline space-x-2">
                                <span id="clock-display" class="text-3xl font-extrabold text-white">00:00:00</span>
                                <span class="text-xs text-slate-400 font-medium">WIB</span>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <button onclick="doClock('clock-in')" class="px-6 py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg shadow-blue-500/20 transition text-xs">
                                Masuk Kerja (Clock In)
                            </button>
                            <button onclick="doClock('clock-out')" class="px-6 py-3.5 bg-slate-800 hover:bg-slate-700 text-white font-bold rounded-xl border border-white/5 transition text-xs">
                                Pulang Kerja (Clock Out)
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Summary Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="glass-card p-6 rounded-2xl">
                        <div class="text-xs text-slate-400 font-semibold mb-2">Gaji Pokok</div>
                        <div class="text-xl font-bold text-white">Rp {{ number_format($employee->basic_salary ?? $employee->base_salary ?? 0, 0, ',', '.') }}</div>
                        <div class="text-[10px] text-slate-500 mt-1">Sesuai kontrak terdaftar</div>
                    </div>
                    <div class="glass-card p-6 rounded-2xl">
                        <div class="text-xs text-slate-400 font-semibold mb-2">Sisa Saldo Cuti</div>
                        <div class="text-xl font-bold text-emerald-400">12 Hari</div>
                        <div class="text-[10px] text-slate-500 mt-1">Tahun berjalan</div>
                    </div>
                    <div class="glass-card p-6 rounded-2xl">
                        <div class="text-xs text-slate-400 font-semibold mb-2">Lokasi Kerja</div>
                        <div class="text-xl font-bold text-blue-400">Jakarta HQ</div>
                        <div class="text-[10px] text-slate-500 mt-1">Geofence aktif 150m</div>
                    </div>
                </div>
            </div>

            <!-- ATTENDANCE TAB -->
            <div id="tab-content-attendance" class="tab-pane hidden space-y-6">
                <div class="glass-card p-6 rounded-2xl">
                    <h2 class="text-lg font-bold text-white mb-4">Riwayat Kehadiran Bulan Ini</h2>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr class="border-b border-white/5 text-slate-400">
                                    <th class="py-3 font-semibold">Tanggal</th>
                                    <th class="py-3 font-semibold">Jam Masuk</th>
                                    <th class="py-3 font-semibold">Jam Pulang</th>
                                    <th class="py-3 font-semibold">Status</th>
                                </tr>
                            </thead>
                            <tbody id="attendance-list" class="divide-y divide-white/5">
                                <tr>
                                    <td colspan="4" class="py-4 text-center text-slate-500">Memuat data kehadiran...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- LEAVES TAB -->
            <div id="tab-content-leaves" class="tab-pane hidden grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Submit form -->
                <div class="glass-card p-6 rounded-2xl md:col-span-1 space-y-4">
                    <h2 class="text-lg font-bold text-white">Ajukan Cuti</h2>
                    <form id="leave-form" onsubmit="submitLeave(event)" class="space-y-4">
                        <div>
                            <label class="block text-[10px] font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Tipe Cuti</label>
                            <select id="leave-type-select" name="leave_type_id" required class="w-full px-3 py-2 bg-slate-800 border border-white/5 rounded-xl text-xs text-white focus:outline-none focus:ring-1 focus:ring-blue-500">
                                <!-- Options populated dynamically -->
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Tanggal Mulai</label>
                            <input type="date" name="start_date" required class="w-full px-3 py-2 bg-slate-800 border border-white/5 rounded-xl text-xs text-white focus:outline-none focus:ring-1 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Tanggal Selesai</label>
                            <input type="date" name="end_date" required class="w-full px-3 py-2 bg-slate-800 border border-white/5 rounded-xl text-xs text-white focus:outline-none focus:ring-1 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Alasan Cuti</label>
                            <textarea name="reason" required placeholder="Tulis alasan..." class="w-full px-3 py-2 bg-slate-800 border border-white/5 rounded-xl text-xs text-white focus:outline-none focus:ring-1 focus:ring-blue-500 h-20"></textarea>
                        </div>
                        <button type="submit" class="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition text-xs shadow-md shadow-blue-500/10">
                            Kirim Permohonan
                        </button>
                    </form>
                </div>

                <!-- History list -->
                <div class="glass-card p-6 rounded-2xl md:col-span-2">
                    <h2 class="text-lg font-bold text-white mb-4">Riwayat Pengajuan Cuti</h2>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr class="border-b border-white/5 text-slate-400">
                                    <th class="py-3 font-semibold">Tipe Cuti</th>
                                    <th class="py-3 font-semibold">Mulai</th>
                                    <th class="py-3 font-semibold">Selesai</th>
                                    <th class="py-3 font-semibold">Total Hari</th>
                                    <th class="py-3 font-semibold">Status</th>
                                </tr>
                            </thead>
                            <tbody id="leave-list" class="divide-y divide-white/5">
                                <tr>
                                    <td colspan="5" class="py-4 text-center text-slate-500">Memuat data cuti...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- PAYSLIPS TAB -->
            <div id="tab-content-payslips" class="tab-pane hidden space-y-6">
                <div class="glass-card p-6 rounded-2xl">
                    <h2 class="text-lg font-bold text-white mb-4">Daftar Slip Gaji Bulanan</h2>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr class="border-b border-white/5 text-slate-400">
                                    <th class="py-3 font-semibold">Periode</th>
                                    <th class="py-3 font-semibold">Gaji Bersih</th>
                                    <th class="py-3 font-semibold">Status Pembayaran</th>
                                    <th class="py-3 font-semibold text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="payslip-list" class="divide-y divide-white/5">
                                <tr>
                                    <td colspan="4" class="py-4 text-center text-slate-500">Memuat data slip gaji...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </main>
    </div>

    <!-- Script for Tab Switching & API interactions -->
    <script>
        // Update Time Clock Display
        setInterval(() => {
            const date = new Date();
            document.getElementById('clock-display').innerText = date.toTimeString().split(' ')[0];
        }, 1000);

        function switchTab(tabId) {
            // Hide all tab panes
            document.querySelectorAll('.tab-pane').forEach(el => el.classList.add('hidden'));
            // Remove active classes from buttons
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('bg-blue-600', 'text-white');
                btn.classList.add('text-slate-400');
            });

            // Show current tab pane
            document.getElementById(`tab-content-${tabId}`).classList.remove('hidden');
            // Add active style to current button
            const activeBtn = document.getElementById(`tab-btn-${tabId}`);
            activeBtn.classList.add('bg-blue-600', 'text-white');
            activeBtn.classList.remove('text-slate-400');

            // Trigger specific page loads
            if (tabId === 'attendance') {
                loadAttendance();
            } else if (tabId === 'leaves') {
                loadLeaves();
            } else if (tabId === 'payslips') {
                loadPayslips();
            }
        }

        // Attendance Presensi Functionality
        function doClock(endpoint) {
            if (!navigator.geolocation) {
                alert("Browser Anda tidak mendukung geolokasi.");
                return;
            }

            navigator.geolocation.getCurrentPosition(position => {
                const lat = position.coords.latitude;
                const lon = position.coords.longitude;

                fetch(`/web-api/${endpoint}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSR-Token': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        latitude: lat,
                        longitude: lon
                    })
                })
                .then(res => res.json())
                .then(data => {
                    alert(data.message || "Presensi berhasil dicatat!");
                })
                .catch(err => {
                    alert("Gagal melakukan presensi.");
                });
            }, () => {
                alert("Mohon izinkan akses lokasi Anda untuk melakukan absensi.");
            });
        }

        function loadAttendance() {
            fetch('/web-api/attendance-history')
                .then(res => res.json())
                .then(data => {
                    const tbody = document.getElementById('attendance-list');
                    tbody.innerHTML = '';
                    if (!data.length) {
                        tbody.innerHTML = `<tr><td colspan="4" class="py-4 text-center text-slate-500">Tidak ada riwayat kehadiran.</td></tr>`;
                        return;
                    }
                    data.forEach(item => {
                        const tr = document.createElement('tr');
                        tr.className = 'border-b border-white/5';
                        tr.innerHTML = `
                            <td class="py-3 text-white">${item.date}</td>
                            <td class="py-3 text-slate-300">${item.clock_in || '-'}</td>
                            <td class="py-3 text-slate-300">${item.clock_out || '-'}</td>
                            <td class="py-3"><span class="px-2 py-0.5 rounded text-[10px] font-bold ${item.status === 'present' || item.status === 'late' ? 'bg-emerald-500/10 text-emerald-400' : 'bg-red-500/10 text-red-400'}">${item.status}</span></td>
                        `;
                        tbody.appendChild(tr);
                    });
                });
        }

        function loadLeaves() {
            // Load Leave Types for form
            fetch('/web-api/leave-history')
                .then(res => res.json())
                .then(data => {
                    const tbody = document.getElementById('leave-list');
                    tbody.innerHTML = '';
                    if (!data.length) {
                        tbody.innerHTML = `<tr><td colspan="5" class="py-4 text-center text-slate-500">Belum ada pengajuan cuti.</td></tr>`;
                    } else {
                        data.forEach(item => {
                            const tr = document.createElement('tr');
                            tr.className = 'border-b border-white/5';
                            tr.innerHTML = `
                                <td class="py-3 text-white font-medium">${item.leave_type?.name || 'Cuti'}</td>
                                <td class="py-3 text-slate-300">${item.start_date}</td>
                                <td class="py-3 text-slate-300">${item.end_date}</td>
                                <td class="py-3 text-slate-300">${item.total_days} Hari</td>
                                <td class="py-3"><span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/10 text-amber-400">${item.status}</span></td>
                            `;
                            tbody.appendChild(tr);
                        });
                    }
                });

            // Populate types dropdown in form
            const select = document.getElementById('leave-type-select');
            select.innerHTML = '<option value="">Pilih Tipe Cuti</option>';
            // Fallback default options
            const defaultTypes = [
                { id: 'AL', name: 'Cuti Tahunan' },
                { id: 'SL', name: 'Cuti Sakit' }
            ];
            defaultTypes.forEach(t => {
                select.innerHTML += `<option value="${t.id}">${t.name}</option>`;
            });
        }

        function submitLeave(e) {
            e.preventDefault();
            const form = document.getElementById('leave-form');
            const formData = new FormData(form);
            const payload = {};
            formData.forEach((val, key) => payload[key] = val);

            // Fetch dynamic leave type from DB if needed
            fetch('/web-api/leave-request', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSR-Token': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(payload)
            })
            .then(res => res.json())
            .then(data => {
                alert(data.message || "Pengajuan cuti berhasil dikirim!");
                form.reset();
                loadLeaves();
            })
            .catch(err => {
                alert("Gagal mengirim pengajuan cuti.");
            });
        }

        function loadPayslips() {
            fetch('/web-api/payslips')
                .then(res => res.json())
                .then(data => {
                    const tbody = document.getElementById('payslip-list');
                    tbody.innerHTML = '';
                    if (!data.length) {
                        tbody.innerHTML = `<tr><td colspan="4" class="py-4 text-center text-slate-500">Tidak ada riwayat slip gaji.</td></tr>`;
                        return;
                    }
                    data.forEach(item => {
                        const tr = document.createElement('tr');
                        tr.className = 'border-b border-white/5';
                        tr.innerHTML = `
                            <td class="py-3 text-white font-medium">${item.period_name || (item.month + '/' + item.year)}</td>
                            <td class="py-3 text-slate-300">Rp ${new Intl.NumberFormat('id-ID').format(item.net_salary)}</td>
                            <td class="py-3"><span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/10 text-emerald-400">${item.status}</span></td>
                            <td class="py-3 text-right">
                                <button onclick="alert('Membuka slip gaji...')" class="px-3 py-1 bg-blue-600/20 hover:bg-blue-600 text-blue-400 hover:text-white rounded text-[10px] font-bold transition">Buka Slip</button>
                            </td>
                        `;
                        tbody.appendChild(tr);
                    });
                });
        }
    </script>
</body>
</html>