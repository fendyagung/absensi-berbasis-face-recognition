@props([
    'statusBarColor' => 'text-black',
    'batteryColor' => 'border-black',
    'homeBarColor' => 'bg-black',
    'statusTime' => '00:00',
    'id' => null,
])

<div {{ $attributes->merge(['class' => 'relative w-[340px] xs:w-[360px] sm:w-[375px] h-[740px] max-h-[92vh] rounded-[44px] overflow-hidden shadow-2xl shadow-black/70 border-[7px] border-neutral-800 flex flex-col bg-white select-none transition-all duration-300 ring-1 ring-white/10']) }} @if($id) id="{{ $id }}" @endif>
    <!-- iOS / Android Style Status Bar -->
    <div class="w-full pt-3 pb-1 px-7 flex items-center justify-between text-xs font-semibold z-20 shrink-0 {{ $statusBarColor }}">
        <span class="tracking-tight text-[13px] font-bold">{{ $statusTime }}</span>
        
        <div class="flex items-center space-x-1.5">
            <!-- Cellular Signal -->
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                <path d="M12 3c-4.97 0-9 4.03-9 9 0 2.12.74 4.07 1.97 5.61L4.35 18.25c-.2.2-.2.51 0 .71.2.2.51.2.71 0l.64-.64C7.24 19.34 9.49 20 12 20c4.97 0 9-4.03 9-9s-4.03-9-9-9zm0 15c-3.31 0-6-2.69-6-6s2.69-6 6-6 6 2.69 6 6-2.69 6-6 6z" opacity="0"/>
                <rect x="2" y="16" width="3" height="4" rx="1"/>
                <rect x="7" y="13" width="3" height="7" rx="1"/>
                <rect x="12" y="9" width="3" height="11" rx="1"/>
                <rect x="17" y="5" width="3" height="15" rx="1"/>
            </svg>
            
            <!-- Wi-Fi -->
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                <path d="M12 4C7.31 4 3.07 5.9 0 8.98L12 21 24 8.98C20.93 5.9 16.69 4 12 4zm0 3.5c3.5 0 6.69 1.4 9 3.68L12 19.3 3 11.18c2.31-2.28 5.5-3.68 9-3.68z"/>
            </svg>

            <!-- Battery -->
            <div class="flex items-center space-x-0.5">
                <div class="w-5 h-2.5 rounded-[4px] border-[1.5px] {{ $batteryColor }} p-0.5 flex items-center">
                    <div class="h-full w-full bg-current rounded-[1px]"></div>
                </div>
                <div class="w-0.5 h-1.5 bg-current rounded-r-sm"></div>
            </div>
        </div>
    </div>

    <!-- Phone Screen Body Content -->
    <div class="flex-1 overflow-y-auto no-scrollbar relative flex flex-col">
        {{ $slot }}
    </div>

    <!-- Bottom Home Bar Indicator -->
    <div class="w-full pb-2 pt-1 flex justify-center items-center z-20 shrink-0 pointer-events-none">
        <div class="w-32 h-1 rounded-full {{ $homeBarColor }} opacity-80"></div>
    </div>
</div>
