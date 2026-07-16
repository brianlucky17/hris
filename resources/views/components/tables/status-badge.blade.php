@props(['status'])

@php
    $statusLower = strtolower($status ?? '');
    $map = [
        'present'   => 'badge-present',
        'hadir'     => 'badge-present',
        'approved'  => 'badge-approved',
        'disetujui' => 'badge-approved',
        'pending'   => 'badge-pending',
        'menunggu'  => 'badge-pending',
        'rejected'  => 'badge-rejected',
        'ditolak'   => 'badge-rejected',
        'absent'    => 'badge-absent',
        'absen'     => 'badge-absent',
        'late'      => 'badge-late',
        'terlambat' => 'badge-late',
        'draft'     => 'badge-draft',
        'paid'      => 'badge-paid',
        'dibayar'   => 'badge-paid',
        'calculated'=> 'badge-draft',
        'locked'    => 'badge-paid',
        'cancelled' => 'badge-rejected',
        'completed' => 'badge-approved',
        'dayoff'    => 'badge-draft',
        'day_off'   => 'badge-draft',
        'holiday'   => 'badge-paid',
    ];
    $badgeClass = $map[$statusLower] ?? 'badge-draft';
@endphp

<span class="badge {{ $badgeClass }}">{{ $status }}</span>
