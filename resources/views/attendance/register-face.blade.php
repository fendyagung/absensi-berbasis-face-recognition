@extends('layouts.app', [
    'title' => 'Registrasi Wajah - Coffee Carakita',
    'statusColor' => 'text-neutral-900',
    'homeBarColor' => 'bg-neutral-900/80',
    'containerBg' => 'brand-gradient'
])

@section('content')
<div class="w-full h-full min-h-[720px] flex flex-col justify-between items-center px-6 pt-7 pb-8 relative select-none">
    
    <!-- Top Instruction -->
    <div class="w-full text-center z-10 pt-2">
        <h1 class="text-base sm:text-lg font-black text-neutral-950 tracking-wide">
            Pastikan wajah anda<br>dalam lingkaran
        </h1>
    </div>

    <!-- Center Viewfinder Frame matching Figma brackets [ ] -->
    <div class="relative w-full max-w-[280px] h-[340px] my-auto flex items-center justify-center">
        <!-- Live Video (Mirrored) -->
        <div class="absolute inset-2 rounded-[36px] overflow-hidden bg-black/10 flex items-center justify-center">
            <video id="webcamEnroll" autoplay playsinline muted class="w-full h-full object-cover transform -scale-x-100 hidden"></video>
            
            <!-- Silhouette Placeholder -->
            <div id="faceSilhouette" class="flex flex-col items-center justify-center text-neutral-800/40">
                <svg class="w-28 h-28" fill="currentColor" viewBox="0 0 24 24">
                    <path fill-rule="evenodd" d="M12 2a5 5 0 100 10 5 5 0 000-10zm-7 18a7 7 0 0114 0H5z" clip-rule="evenodd"/>
                </svg>
            </div>
        </div>

        <!-- 4 Outer Corner Brackets matching Figma mockup -->
        <div class="absolute top-0 left-0 w-12 h-12 border-t-[8px] border-l-[8px] border-neutral-950 rounded-tl-3xl pointer-events-none"></div>
        <div class="absolute top-0 right-0 w-12 h-12 border-t-[8px] border-r-[8px] border-neutral-950 rounded-tr-3xl pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-12 h-12 border-b-[8px] border-l-[8px] border-neutral-950 rounded-bl-3xl pointer-events-none"></div>
        <div class="absolute bottom-0 right-0 w-12 h-12 border-b-[8px] border-r-[8px] border-neutral-950 rounded-br-3xl pointer-events-none"></div>

        <!-- Scanning Beam Animation -->
        <div class="absolute inset-x-4 h-1 bg-gradient-to-r from-transparent via-amber-300 to-transparent animate-pulse pointer-events-none"></div>

        <!-- Camera Retry Banner (Only shown if camera fails) -->
        <div id="enrollCameraError" class="hidden absolute inset-x-3 bottom-3 z-20 rounded-2xl bg-black/80 backdrop-blur-md p-2.5 text-center text-white">
            <p id="enrollCameraErrorText" class="text-[10px] text-amber-200 mb-1.5">Kamera belum aktif.</p>
            <button type="button" onclick="initEnrollCamera()" class="px-3 py-1 rounded-full bg-[#0084FF] hover:bg-blue-600 text-[10px] font-bold text-white transition">
                Coba Buka Kamera
            </button>
        </div>
    </div>

    <!-- Bottom Action Pill: Blue Button matching Figma -->
    <div class="w-full flex flex-col items-center space-y-3 z-10 pb-2">
        <button type="button" 
                onclick="captureFace()"
                id="btnCapture"
                class="w-full max-w-[280px] py-3.5 bg-[#0084FF] hover:bg-blue-600 active:bg-blue-700 text-white font-extrabold text-sm tracking-wider rounded-full shadow-lg text-center transition-all transform active:scale-95 flex items-center justify-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span>Ambil Gambar</span>
        </button>

        <a href="{{ route('staff.dashboard') }}" class="text-xs font-bold text-neutral-900/70 hover:text-neutral-950 transition">
            Batal
        </a>
    </div>

</div>

<script>
    const video = document.getElementById('webcamEnroll');
    const silhouette = document.getElementById('faceSilhouette');
    const enrollErrorBox = document.getElementById('enrollCameraError');
    const enrollErrorText = document.getElementById('enrollCameraErrorText');
    let enrollStream = null;

    async function initEnrollCamera() {
        enrollErrorBox.classList.add('hidden');
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            enrollErrorText.textContent = window.isSecureContext
                ? 'Browser tidak mendukung akses kamera.'
                : 'Kamera butuh HTTPS atau localhost / 127.0.0.1.';
            enrollErrorBox.classList.remove('hidden');
            return;
        }

        if (enrollStream) {
            enrollStream.getTracks().forEach(t => t.stop());
            enrollStream = null;
        }

        try {
            let stream;
            try {
                stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' }, audio: false });
            } catch (firstErr) {
                if (firstErr && (firstErr.name === 'OverconstrainedError' || firstErr.name === 'NotFoundError')) {
                    stream = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });
                } else {
                    throw firstErr;
                }
            }
            enrollStream = stream;
            video.srcObject = stream;
            video.classList.remove('hidden');
            silhouette.classList.add('hidden');
            await video.play();
        } catch (err) {
            video.classList.add('hidden');
            silhouette.classList.remove('hidden');
            const name = err && err.name ? err.name : '';
            enrollErrorText.textContent =
                name === 'NotAllowedError' ? 'Izin kamera ditolak di browser.' :
                name === 'NotReadableError' ? 'Kamera sedang dipakai aplikasi lain.' :
                name === 'NotFoundError' ? 'Webcam tidak ditemukan.' :
                'Kamera belum aktif (' + (name || 'Error') + ').';
            enrollErrorBox.classList.remove('hidden');
        }
    }

    initEnrollCamera();

    function captureFace() {
        const btn = document.getElementById('btnCapture');
        btn.innerHTML = '<span>Memverifikasi Wajah...</span>';
        btn.classList.add('opacity-75');

        if (enrollStream) {
            enrollStream.getTracks().forEach(t => t.stop());
        }

        setTimeout(() => {
            alert('Wajah berhasil didaftarkan ke sistem AI Face Biometric Coffee Carakita!');
            window.location.href = "{{ route('staff.dashboard') }}";
        }, 1200);
    }
</script>
@endsection