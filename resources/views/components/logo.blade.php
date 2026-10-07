@props(['size' => 'md', 'showText' => true])

@php
    $dim = match($size) {
        'sm' => 'w-7 h-7',
        'lg' => 'w-16 h-16',
        'xl' => 'w-24 h-24',
        default => 'w-10 h-10',
    };
    $textSize = match($size) {
        'sm' => 'text-lg',
        'lg' => 'text-2xl',
        'xl' => 'text-3xl',
        default => 'text-xl',
    };
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 font-bold tracking-tight select-none']) }}>
    <div class="relative {{ $dim }} flex items-center justify-center shrink-0">
        <!-- Sunburst Radiance -->
        <svg class="w-full h-full drop-shadow-md" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="sunGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#fb923c" />
                    <stop offset="100%" stop-color="#ea580c" />
                </linearGradient>
                <linearGradient id="bulbGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                    <stop offset="0%" stop-color="#fef08a" />
                    <stop offset="100%" stop-color="#f59e0b" />
                </linearGradient>
                <linearGradient id="bookGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#0284c7" />
                    <stop offset="100%" stop-color="#0369a1" />
                </linearGradient>
            </defs>

            <!-- Rays of Knowledge -->
            <g stroke="url(#sunGrad)" stroke-width="3" stroke-linecap="round" opacity="0.9">
                <line x1="50" y1="12" x2="50" y2="4" />
                <line x1="72" y1="21" x2="79" y2="14" />
                <line x1="86" y1="43" x2="94" y2="43" />
                <line x1="28" y1="21" x2="21" y2="14" />
                <line x1="14" y1="43" x2="6" y2="43" />
            </g>

            <!-- Lightbulb -->
            <circle cx="50" cy="40" r="16" fill="url(#bulbGrad)" filter="drop-shadow(0px 0px 4px rgba(245,158,11,0.5))" />
            
            <!-- Graduation Mortarboard on Top -->
            <polygon points="50,22 68,29 50,36 32,29" fill="#1e293b" />
            <polygon points="50,22 68,29 50,36 32,29" stroke="#ea580c" stroke-width="1.2" />
            <rect x="42" y="34" width="16" height="5" rx="1.5" fill="#0f172a" />
            <line x1="64" y1="30" x2="67" y2="40" stroke="#f59e0b" stroke-width="1.5" stroke-linecap="round" />
            <circle cx="67" cy="41" r="1.5" fill="#f59e0b" />

            <!-- Open Book Base -->
            <path d="M50 64 C42 61 24 59 14 65 L14 77 C24 71 42 73 50 78 C58 73 76 71 86 77 L86 65 C76 59 58 61 50 64 Z" fill="url(#bookGrad)" />
            <path d="M50 64 L50 78" stroke="#38bdf8" stroke-width="2" stroke-linecap="round" />
            <!-- Book orange edge highlights -->
            <path d="M14 77 L50 78 L86 77" stroke="#ea580c" stroke-width="2" stroke-linecap="round" fill="none" />
        </svg>
    </div>
    @if($showText)
        <div class="flex items-center">
            <span class="text-sky-400 {{ $textSize }} font-extrabold tracking-wide">ILMU</span>
            <span class="text-orange-500 {{ $textSize }} font-black tracking-wide ml-0.5">HUB</span>
        </div>
    @endif
</div>
