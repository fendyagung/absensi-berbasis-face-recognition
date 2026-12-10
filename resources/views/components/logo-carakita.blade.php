@props([
    'textColor' => 'text-white',
    'showSubtitle' => false,
    'size' => 'normal', // 'normal', 'large', 'small'
])

@php
    $scale = match($size) {
        'small' => 'scale-75',
        'large' => 'scale-110 sm:scale-125',
        default => 'scale-90 sm:scale-100'
    };
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center text-center select-none ' . $scale]) }}>
    <!-- Reclining Wooden Mannequin & Carakita Typography matching Figma -->
    <div class="relative flex flex-col items-center">
        
        <!-- Mannequin / Wooden Figure Lying Down (Pixel-perfect Vector) -->
        <svg class="w-48 h-20 -mb-3 text-white drop-shadow-sm" viewBox="0 0 200 90" fill="none" xmlns="http://www.w3.org/2000/svg">
            <!-- Head resting on palm -->
            <polygon points="40,22 55,20 54,34 38,36" fill="white" />
            <!-- Head joint / neck -->
            <circle cx="50" cy="38" r="4.5" fill="white"/>
            
            <!-- Left Arm supporting chin -->
            <path d="M 40 33 L 36 54 L 62 58" stroke="white" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/>
            
            <!-- Torso (Chest + Pelvis blocks) -->
            <!-- Chest -->
            <polygon points="56,38 90,44 87,60 52,56" fill="white" rx="2"/>
            <!-- Waist joint -->
            <circle cx="92" cy="53" r="5" fill="white"/>
            <!-- Pelvis -->
            <polygon points="94,46 118,52 114,64 92,60" fill="white"/>
            
            <!-- Right Arm resting forward -->
            <path d="M 68 47 L 85 57 L 102 58" stroke="white" stroke-width="4" stroke-linecap="round"/>
            
            <!-- Legs propped up casually -->
            <!-- Thigh 1 (bent up) -->
            <path d="M 116 57 L 142 34 L 175 42" stroke="white" stroke-width="5.5" stroke-linecap="round" stroke-linejoin="round"/>
            <!-- Knee joint 1 -->
            <circle cx="142" cy="34" r="5" fill="white"/>
            <!-- Foot 1 -->
            <polygon points="175,42 186,43 183,48 173,46" fill="white"/>
            
            <!-- Leg 2 (behind) -->
            <path d="M 116 60 L 146 44 L 172 56" stroke="white" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" opacity="0.9"/>
            <!-- Knee joint 2 -->
            <circle cx="146" cy="44" r="4" fill="white"/>
            <!-- Foot 2 -->
            <polygon points="172,56 182,57 179,62 170,60" fill="white"/>
        </svg>

        <!-- "Carakita" Hand-crafted Display Lettering matching Figma -->
        <svg class="w-56 h-18 text-white drop-shadow-sm -mt-2" viewBox="0 0 240 70" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
            <!-- C -->
            <path d="M 38 22 C 30 18, 14 26, 14 42 C 14 58, 28 66, 38 62 C 43 60, 45 56, 42 53 C 39 50, 36 53, 33 55 C 27 58, 20 54, 20 42 C 20 30, 27 25, 33 28 C 36 30, 39 27, 41 24 C 41 23, 40 22, 38 22 Z"/>
            
            <!-- a -->
            <path d="M 52 38 C 47 38, 43 43, 43 50 C 43 57, 48 62, 54 62 C 58 62, 61 59, 63 56 L 63 61 C 63 63, 67 63, 67 61 L 67 42 C 67 36, 62 33, 56 33 C 50 33, 46 36, 46 38 C 46 40, 49 41, 50 40 C 52 38, 54 37, 56 37 C 60 37, 63 39, 63 43 L 53 43 C 48 43, 45 46, 45 50 C 45 54, 48 57, 53 57 C 58 57, 61 54, 63 50 L 63 47 C 63 47, 57 38, 52 38 Z"/>
            
            <!-- r -->
            <path d="M 74 35 L 74 61 C 74 63, 79 63, 79 61 L 79 47 C 82 42, 87 40, 91 42 C 93 43, 95 40, 94 37 C 93 35, 89 35, 86 37 C 82 40, 79 43, 79 45 L 79 35 C 79 33, 74 33, 74 35 Z"/>
            
            <!-- a -->
            <path d="M 104 38 C 99 38, 95 43, 95 50 C 95 57, 100 62, 106 62 C 110 62, 113 59, 115 56 L 115 61 C 115 63, 119 63, 119 61 L 119 42 C 119 36, 114 33, 108 33 C 102 33, 98 36, 98 38 C 98 40, 101 41, 102 40 C 104 38, 106 37, 108 37 C 112 37, 115 39, 115 43 L 105 43 C 100 43, 97 46, 97 50 C 97 54, 100 57, 105 57 C 110 57, 113 54, 115 50 L 115 47 C 115 47, 109 38, 104 38 Z"/>
            
            <!-- k -->
            <path d="M 126 18 L 126 61 C 126 63, 131 63, 131 61 L 131 46 L 141 36 C 143 34, 141 31, 138 32 L 131 40 L 131 18 C 131 16, 126 16, 126 18 Z M 132 44 L 143 61 C 145 63, 149 61, 147 58 L 137 42 Z"/>
            
            <!-- i -->
            <circle cx="157" cy="25" r="3.5"/>
            <path d="M 154 35 L 154 61 C 154 63, 159 63, 159 61 L 159 35 C 159 33, 154 33, 154 35 Z"/>
            
            <!-- t -->
            <path d="M 172 23 L 172 32 L 166 32 C 164 32, 164 36, 166 36 L 172 36 L 172 54 C 172 59, 175 62, 180 61 C 183 60, 183 56, 180 56 C 178 56, 177 55, 177 52 L 177 36 L 183 36 C 185 36, 185 32, 183 32 L 177 32 L 177 23 C 177 21, 172 21, 172 23 Z"/>
            
            <!-- a -->
            <path d="M 197 38 C 192 38, 188 43, 188 50 C 188 57, 193 62, 199 62 C 203 62, 206 59, 208 56 L 208 61 C 208 63, 212 63, 212 61 L 212 42 C 212 36, 207 33, 201 33 C 195 33, 191 36, 191 38 C 191 40, 194 41, 195 40 C 197 38, 199 37, 201 37 C 205 37, 208 39, 208 43 L 198 43 C 193 43, 190 46, 190 50 C 190 54, 193 57, 198 57 C 203 57, 206 54, 208 50 L 208 47 C 208 47, 202 38, 197 38 Z"/>
        </svg>

    </div>

    @if($showSubtitle)
        <div class="mt-4 flex flex-col items-center tracking-widest text-neutral-950">
            <h2 class="text-xl sm:text-2xl font-black tracking-[0.25em] text-neutral-950 uppercase drop-shadow-xs">
                PRESENSI
            </h2>
            <h3 class="text-[11px] sm:text-xs font-bold tracking-[0.35em] text-neutral-900/90 uppercase mt-2">
                KEHADIRAN KARYAWAN
            </h3>
        </div>
    @endif
</div>
