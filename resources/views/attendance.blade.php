@extends('layouts.app')

@section('title', 'Absensi')

@section('content')
    <div class="space-y-6">
        <div class="card bg-base-100 shadow-sm border border-base-200">
            <div class="card-body">
                <h1 class="card-title text-3xl font-bold text-primary">Portal Absensi</h1>
                <p class="text-base-content/75">Gunakan portal ini untuk melakukan Clock In dan Clock Out secara akurat sesuai lokasi kerja Anda.</p>
            </div>
        </div>

        <div class="card bg-base-100 shadow-sm border border-base-200">
            <div class="card-body p-0 sm:p-6">
                @livewire('attendance-portal')
            </div>
        </div>
    </div>
@endsection
