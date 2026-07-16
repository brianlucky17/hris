@props(['label' => '', 'value' => '-'])

<div class="bg-slate-950/60 p-4 rounded-xl border border-slate-800/40">
    <span class="text-[10px] text-slate-500 uppercase tracking-widest font-bold block">{{ $label }}</span>
    <span class="text-sm font-semibold mt-1.5 block text-slate-200">{{ $value }}</span>
</div>
