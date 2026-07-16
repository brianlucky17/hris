@props([
    'icon' => 'activity',
    'label' => '',
    'value' => '',
    'sublabel' => '',
    'color' => 'indigo',
    'trend' => null,
])

@php
    $colorMap = [
        'indigo'  => 'text-indigo-400 bg-indigo-500/10 border-indigo-500/20',
        'emerald' => 'text-emerald-400 bg-emerald-500/10 border-emerald-500/20',
        'rose'    => 'text-rose-400 bg-rose-500/10 border-rose-500/20',
        'amber'   => 'text-amber-400 bg-amber-500/10 border-amber-500/20',
        'violet'  => 'text-violet-400 bg-violet-500/10 border-violet-500/20',
        'cyan'    => 'text-cyan-400 bg-cyan-500/10 border-cyan-500/20',
    ];
    $colors = $colorMap[$color] ?? $colorMap['indigo'];
    $iconColor = explode(' ', $colors)[0];
@endphp

<div class="glass-card rounded-2xl p-5 flex flex-col gap-4">
    <div class="flex items-center justify-between">
        <div class="w-10 h-10 rounded-xl {{ $colors }} border flex items-center justify-center shrink-0">
            <i data-lucide="{{ $icon }}" class="w-5 h-5 {{ $iconColor }}"></i>
        </div>
        @if($trend)
            <span class="text-[10px] font-bold {{ $trend > 0 ? 'text-emerald-400' : 'text-rose-400' }}">
                {{ $trend > 0 ? '+' : '' }}{{ $trend }}%
            </span>
        @endif
    </div>
    <div>
        <span class="text-[10px] font-bold uppercase tracking-widest text-slate-500 block">{{ $label }}</span>
        <span class="text-xl font-bold text-slate-100 block mt-1">{{ $value }}</span>
        @if($sublabel)
            <span class="text-[10px] text-slate-500 font-medium block mt-0.5">{{ $sublabel }}</span>
        @endif
    </div>
</div>
