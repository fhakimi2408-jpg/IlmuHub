@props(['size' => 'md', 'showText' => true, 'type' => 'icon'])

@php
    $boxDim = match($size) {
        'xs' => 'w-7 h-7 rounded-lg p-0.5',
        'sm' => 'w-9 h-9 rounded-xl p-1',
        'lg' => 'w-16 h-16 rounded-2xl p-2',
        'xl' => 'w-24 h-24 rounded-3xl p-3',
        '2xl' => 'w-32 h-32 rounded-3xl p-4',
        default => 'w-11 h-11 rounded-xl p-1.5',
    };
    $textSize = match($size) {
        'xs' => 'text-sm',
        'sm' => 'text-lg',
        'lg' => 'text-2xl',
        'xl' => 'text-3xl',
        '2xl' => 'text-4xl',
        default => 'text-xl',
    };
    $imgDim = match($size) {
        'xs' => 'h-6 w-auto',
        'sm' => 'h-8 w-auto',
        'lg' => 'h-14 w-auto',
        'xl' => 'h-20 w-auto',
        '2xl' => 'h-28 w-auto',
        default => 'h-10 w-auto',
    };
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 font-bold tracking-tight select-none']) }}>
    @if($type === 'full')
        <img src="{{ asset('images/logo.png') }}" alt="MetaHub" class="{{ $imgDim }} object-contain drop-shadow-md shrink-0">
    @else
        <div class="{{ $boxDim }} bg-gradient-to-tr from-slate-900 via-slate-800 to-slate-900 border border-slate-700/70 flex items-center justify-center shrink-0 shadow-sm shadow-orange-500/10">
            <img src="{{ asset('images/logo-icon.png') }}" alt="MetaHub Logo" class="w-full h-full object-contain">
        </div>
        @if($showText)
            <div class="flex items-center leading-none">
                <span class="text-sky-400 {{ $textSize }} font-black tracking-tight">Meta</span><span class="text-orange-500 {{ $textSize }} font-black tracking-tight ml-0.5">Hub</span>
            </div>
        @endif
    @endif
</div>
