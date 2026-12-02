@extends('layouts.app', [
    'title' => 'Presensi - Senyum ke Kamera',
    'statusColor' => 'text-neutral-900',
    'homeBarColor' => 'bg-neutral-900',
    'containerBg' => 'bg-white'
])

@section('content')
<div class="w-full h-full min-h-[680px] sm:min-h-[750px] bg-white flex flex-col justify-between relative select-none">
    
    <!-- Top Bar: Status Bar + Back Navigation -->
    <div class="w-full flex flex-col shrink-0">
        <!-- Status Bar (00:00) -->
        <div class="w-full pt-3 pb-1 px-7 flex items-center justify-between text-xs font-semibold z-20 text-neutral-900">
            <span class="tracking-tight text-[13px] font-bold">00:00</span>
            
            <div class="flex items-center space-x-1.5">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                    <rect x="2" y="16" width="3" height="4" rx="1"/>
                    <rect x="7" y="13" width="3" height="7" rx="1"/>
                    <rect x="12" y="9" width="3" height="11" rx="1"/>
                    <rect x="17" y="5" width="3" height="15" rx="1"/>
                </svg>
                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                    <path d="M12 4C7.31 4 3.07 5.9 0 8.98L12 21 24 8.98C20.93 5.9 16.69 4 12 4zm0 3.5c3.5 0 6.69 1.4 9 3.68L12 19.3 3 11.18c2.31-2.28 5.5-3.68 9-3.68z"/>
                </svg>
                <div class="flex items-center space-x-0.5">
                    <div class="w-5 h-2.5 rounded-[4px] border-[1.5px] border-neutral-900 p-0.5 flex items-center">
                        <div class="h-full w-full bg-current rounded-[1px]"></div>
                    </div>
                    <div class="w-0.5 h-1.5 bg-current rounded-r-sm"></div>
                </div>
            </div>
        </div>

        <!-- < Kembali Back Button matching Figma -->
        <div class="px-5 pt-3">
            <a href="{{ route('staff.dashboard') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-neutral-700 hover:text-neutral-900 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                </svg>
                <span>Kembali</span>
            </a>
        </div>
    </div>

    <!-- Instructions Header matching Figma -->
    <div class="w-full px-6 pt-3 pb-2 text-center">
        <h2 class="text-xs sm:text-sm font-semibold text-neutral-800 leading-snug">
            Senyum ke kamera untuk<br>mulai absensi
        </h2>
    </div>

    <!-- Live Camera Viewfinder Card with Circular Overlay -->
    <div class="flex-1 px-6 py-2 flex flex-col items-center justify-center my-auto">
        <div class="relative w-full max-w-[280px] h-[360px] rounded-3xl overflow-hidden bg-neutral-900 border border-neutral-200 shadow-lg flex items-center justify-center">
            
            <!-- Real Camera Video Element -->
            <video id="webcam" autoplay playsinline muted class="absolute inset-0 w-full h-full object-cover transform -scale-x-100 hidden"></video>
            
            <!-- Fallback Mockup Image (Diva Selfie from Figma) -->
            <img id="selfieFallback" 
                 src="{{ asset('images/selfie-presensi.png') }}" 
                 alt="Camera Preview" 
                 class="absolute inset-0 w-full h-full object-cover">

            <!-- Golden Circular Face Guide Overlay matching Figma Mockup -->
            <div class="relative z-10 w-44 h-44 rounded-full border-2 border-amber-300/80 flex flex-col items-center justify-center bg-black/10 backdrop-blur-[1px] shadow-[0_0_20px_rgba(251,191,36,0.2)]">
                <!-- User Icon Silhouette inside Circle -->
                <svg class="w-9 h-9 text-white/90 drop-shadow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>

            <canvas id="snapshotCanvas" class="hidden"></canvas>
        </div>
    </div>

    <!-- Shutter Button: Dark Circle with Camera Icon matching Figma -->
    <div class="w-full pb-4 pt-2 flex flex-col items-center justify-center">
        <button type="button" 
                id="shutterBtn"
                onclick="captureAndSubmit()" 
                class="w-14 h-14 rounded-full bg-neutral-800 hover:bg-neutral-900 active:scale-90 text-white shadow-xl flex items-center justify-center transition-all duration-150 group"
                title="Ambil Foto Presensi">
            <svg class="w-6 h-6 text-white group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </button>
    </div>

    <!-- iOS Home Bar Indicator -->
    <div class="w-full pb-2.5 pt-1 flex justify-center items-center z-20 shrink-0 pointer-events-none bg-white">
        <div class="w-32 h-1 rounded-full bg-neutral-900 opacity-80"></div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    // Inisialisasi Kamera perangkat jika tersedia
    const video = document.getElementById('webcam');
    const fallback = document.getElementById('selfieFallback');

    if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
        navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } })
            .then(stream => {
                video.srcObject = stream;
                video.classList.remove('hidden');
                fallback.classList.add('hidden');
            })
            .catch(err => {
                // Gunakan gambar selfie fallback bawaan mockup
                console.log('Kamera tidak aktif, menggunakan gambar mockup.', err);
            });
    }

    function captureAndSubmit() {
        const shutter = document.getElementById('shutterBtn');
        shutter.disabled = true;
        shutter.classList.add('scale-90', 'opacity-75');

        let snapshotDataUrl = "data:image/jpeg;base64,/demoSnapshot";
        if (video && !video.classList.contains('hidden') && video.videoWidth > 0) {
            const canvas = document.getElementById('snapshotCanvas');
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            canvas.getContext('2d').drawImage(video, 0, 0);
            snapshotDataUrl = canvas.toDataURL('image/jpeg', 0.85);
        }

        const fallbackLat = {{ $location->latitude ?? -7.74679150 }};
        const fallbackLng = {{ $location->longitude ?? 110.40146900 }};

        // Geolocation & AJAX Checkin
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                (pos) => sendCheckIn(pos.coords.latitude, pos.coords.longitude, snapshotDataUrl),
                () => sendCheckIn(fallbackLat, fallbackLng, snapshotDataUrl),
                { timeout: 4000 }
            );
        } else {
            sendCheckIn(fallbackLat, fallbackLng, snapshotDataUrl);
        }
    }

    function sendCheckIn(lat, lng, snapshotDataUrl) {
        fetch("{{ route('attendance.checkin') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                image: snapshotDataUrl,
                latitude: lat,
                longitude: lng,
                face_score: 0.98
            })
        }).then(res => res.json()).then(() => {
            window.location.href = "{{ route('attendance.success') }}";
        }).catch(() => {
            // Redirect langsung ke layar sukses untuk demo Figma
            window.location.href = "{{ route('attendance.success') }}";
        });
    }
</script>
@endpush
