@extends('layouts.kiosk')

@section('title', 'Mode Kios Buku Tamu Digital')

@section('content')
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6500)"
             class="kiosk-enter mb-5 bg-gradient-to-r from-emerald-500 to-teal-500 text-white px-4 sm:px-6 py-4 rounded-2xl shadow-xl shadow-emerald-500/20 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center shrink-0">
                    <i data-lucide="check-circle-2" class="w-6 h-6"></i>
                </div>
                <div>
                    <div class="font-bold text-sm sm:text-base">Kunjungan Berhasil Dicatat!</div>
                    <div class="text-xs sm:text-sm text-emerald-50">{{ session('success') }}</div>
                </div>
            </div>
            <button @click="show = false" class="text-white/80 hover:text-white p-1">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="kiosk-enter mb-5 bg-red-50/90 backdrop-blur border border-red-200 text-red-800 px-4 sm:px-5 py-4 rounded-2xl shadow-sm">
            <div class="font-semibold text-sm mb-1 flex items-center gap-1.5">
                <i data-lucide="alert-circle" class="w-4 h-4 text-red-600"></i>
                <span>Mohon lengkapi data berikut:</span>
            </div>
            <ul class="list-disc list-inside text-xs space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Welcome Glass Card --}}
    <div class="kiosk-enter mb-5 rounded-2xl bg-white/70 backdrop-blur-2xl border border-white/90 shadow-[0_12px_36px_-12px_rgba(14,165,233,0.22)] p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-cyan-500 to-blue-600 text-white flex items-center justify-center shadow-[0_8px_20px_-6px_rgba(14,165,233,0.55)] shrink-0">
                <i data-lucide="sparkles" class="w-5 h-5"></i>
            </div>
            <div>
                <h1 class="text-base sm:text-lg font-extrabold text-slate-800">Selamat Datang di SMP Negeri 1 Sampang</h1>
                <p class="text-xs text-slate-500">Silakan isi buku tamu digital di bawah ini. Praktis, cepat, dan ramah perangkat HP.</p>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-2 self-start sm:self-center shrink-0">
            <a href="{{ route('bhp.permintaan.public') }}"
               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-sky-50 hover:bg-sky-100 border border-sky-200/80 text-[11px] font-semibold text-blue-700 transition">
                <i data-lucide="package-plus" class="w-3.5 h-3.5"></i>
                <span>Permintaan BHP</span>
            </a>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-cyan-50 border border-cyan-200/80 text-[11px] font-semibold text-sky-700">
                <span class="w-2 h-2 rounded-full bg-cyan-500 animate-pulse"></span>
                Check-In Otomatis
            </span>
        </div>
    </div>

    {{-- Main Glass Form --}}
    <div class="kiosk-enter rounded-3xl bg-white/75 backdrop-blur-2xl shadow-[0_20px_55px_-15px_rgba(37,99,235,0.20)] overflow-hidden border border-white/95">
        <div class="h-1.5 w-full bg-gradient-to-r from-cyan-400 via-blue-500 to-sky-400"></div>

        <form method="POST" action="{{ route('buku-tamu.store') }}" id="kioskForm" class="p-4 sm:p-7">
            @csrf
            <div style="display:none;" aria-hidden="true">
                <label for="website_url">Website</label>
                <input type="text" name="website_url" id="website_url" tabindex="-1" autocomplete="off">
            </div>
            <input type="hidden" name="foto_base64" id="foto_base64">
            <input type="hidden" name="ttd_base64" id="ttd_base64">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8">
                {{-- Left: Data Tamu --}}
                <div class="lg:col-span-7 space-y-4">
                    <div class="flex items-center gap-2 pb-2 border-b border-sky-100">
                        <span class="w-6 h-6 rounded-lg bg-sky-100 text-blue-700 text-xs font-bold flex items-center justify-center">1</span>
                        <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wide">Identitas &amp; Tujuan Kunjungan</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 sm:gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                                Nama Lengkap <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required maxlength="100"
                                   placeholder="Contoh: Drs. Ahmad Suryadi"
                                   class="w-full px-3.5 py-3 sm:py-2.5 rounded-xl bg-white/85 border border-sky-200/90 focus:bg-white focus:border-cyan-400 focus:ring-4 focus:ring-cyan-400/20 outline-none text-base sm:text-sm transition">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                                Kategori Tamu <span class="text-red-500">*</span>
                            </label>
                            <select name="kategori" id="kategoriSelect" required
                                    class="w-full px-3.5 py-3 sm:py-2.5 rounded-xl bg-white/85 border border-sky-200/90 focus:bg-white focus:border-cyan-400 focus:ring-4 focus:ring-cyan-400/20 outline-none text-base sm:text-sm transition">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategoriList as $kat)
                                    <option value="{{ $kat }}" @selected(old('kategori') === $kat)>{{ $kat }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Quick-tap category chips for mobile convenience --}}
                    <div class="flex flex-wrap gap-1.5">
                        @foreach($kategoriList as $kat)
                            <button type="button"
                                    onclick="document.getElementById('kategoriSelect').value = @js($kat)"
                                    class="px-2.5 py-1 rounded-full text-[11px] font-medium bg-sky-50/90 hover:bg-cyan-100 text-sky-800 border border-sky-200/80 transition active:scale-95">
                                {{ $kat }}
                            </button>
                        @endforeach
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 sm:gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                                Instansi / Alamat <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="instansi_alamat" value="{{ old('instansi_alamat') }}" required maxlength="150"
                                   placeholder="Contoh: Dinas Pendidikan / Jl. Merdeka No. 5"
                                   class="w-full px-3.5 py-3 sm:py-2.5 rounded-xl bg-white/85 border border-sky-200/90 focus:bg-white focus:border-cyan-400 focus:ring-4 focus:ring-cyan-400/20 outline-none text-base sm:text-sm transition">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                                No. HP / WhatsApp <span class="text-red-500">*</span>
                            </label>
                            <input type="tel" name="no_hp" value="{{ old('no_hp') }}" required maxlength="16"
                                   placeholder="08xxxxxxxxxx"
                                   class="w-full px-3.5 py-3 sm:py-2.5 rounded-xl bg-white/85 border border-sky-200/90 focus:bg-white focus:border-cyan-400 focus:ring-4 focus:ring-cyan-400/20 outline-none text-base sm:text-sm transition">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                            Pihak yang Dituju <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="pihak_dituju" value="{{ old('pihak_dituju') }}" required maxlength="150"
                               placeholder="Contoh: Kepala Sekolah / Kepala TU / Wali Kelas VIII-A"
                               class="w-full px-3.5 py-3 sm:py-2.5 rounded-xl bg-white/85 border border-sky-200/90 focus:bg-white focus:border-cyan-400 focus:ring-4 focus:ring-cyan-400/20 outline-none text-base sm:text-sm transition">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                            Keperluan Kunjungan <span class="text-red-500">*</span>
                        </label>
                        <textarea name="keperluan" rows="3" required maxlength="500"
                                  placeholder="Jelaskan keperluan kunjungan Anda secara singkat..."
                                  class="w-full px-3.5 py-3 sm:py-2.5 rounded-xl bg-white/85 border border-sky-200/90 focus:bg-white focus:border-cyan-400 focus:ring-4 focus:ring-cyan-400/20 outline-none text-base sm:text-sm transition">{{ old('keperluan') }}</textarea>
                    </div>
                </div>

                {{-- Right: Foto & Tanda Tangan --}}
                <div class="lg:col-span-5 space-y-5">
                    <div class="flex items-center gap-2 pb-2 border-b border-sky-100">
                        <span class="w-6 h-6 rounded-lg bg-sky-100 text-blue-700 text-xs font-bold flex items-center justify-center">2</span>
                        <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wide">Foto &amp; Tanda Tangan</h2>
                    </div>

                    {{-- Foto Card --}}
                    <div class="bg-sky-50/60 backdrop-blur rounded-2xl p-3.5 sm:p-4 border border-sky-200/80">
                        <div class="flex items-center justify-between mb-2.5">
                            <span class="text-xs sm:text-sm font-bold text-slate-700 flex items-center gap-1.5">
                                <i data-lucide="camera" class="w-4 h-4 text-blue-600"></i>
                                Foto Pengunjung
                            </span>
                            <span id="camStatus" class="text-[11px] font-medium text-slate-500">Menyiapkan kamera...</span>
                        </div>

                        <div class="relative bg-slate-900 rounded-xl overflow-hidden aspect-video flex items-center justify-center shadow-inner">
                            <video id="webcamVideo" autoplay playsinline muted class="w-full h-full object-cover"></video>
                            <img id="capturedPhoto" class="hidden w-full h-full object-cover" alt="Foto Tamu">
                            <canvas id="webcamCanvas" class="hidden"></canvas>
                        </div>

                        <div class="mt-3 grid grid-cols-2 gap-2">
                            <button type="button" id="btnCapture"
                                    class="py-2.5 px-3 rounded-xl bg-gradient-to-r from-blue-600 to-sky-500 hover:from-blue-700 hover:to-sky-600 text-white text-xs font-semibold shadow-sm transition flex items-center justify-center gap-1.5">
                                <i data-lucide="aperture" class="w-4 h-4"></i>
                                <span>Ambil Foto</span>
                            </button>
                            <button type="button" id="btnRetake"
                                    class="hidden py-2.5 px-3 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-semibold transition flex items-center justify-center gap-1.5">
                                <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                                <span>Ulangi Foto</span>
                            </button>
                            <label for="mobileCameraInput"
                                   class="py-2.5 px-3 rounded-xl bg-white hover:bg-sky-50 border border-sky-200 text-blue-700 text-xs font-semibold transition flex items-center justify-center gap-1.5 cursor-pointer">
                                <i data-lucide="smartphone" class="w-4 h-4"></i>
                                <span>Kamera HP</span>
                            </label>
                            <input type="file" id="mobileCameraInput" accept="image/*" capture="user" class="hidden">
                        </div>
                    </div>

                    {{-- Signature Card --}}
                    <div class="bg-sky-50/60 backdrop-blur rounded-2xl p-3.5 sm:p-4 border border-sky-200/80">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs sm:text-sm font-bold text-slate-700 flex items-center gap-1.5">
                                <i data-lucide="pen-tool" class="w-4 h-4 text-blue-600"></i>
                                Tanda Tangan Digital <span class="text-red-500">*</span>
                            </span>
                            <button type="button" id="btnClearSig"
                                    class="px-2.5 py-1 rounded-lg bg-red-50 hover:bg-red-100 text-xs text-red-600 font-semibold transition">
                                Hapus
                            </button>
                        </div>
                        <canvas id="signaturePad" width="460" height="180"
                                class="w-full h-40 sm:h-36 bg-white border-2 border-dashed border-sky-300 rounded-xl cursor-crosshair touch-none shadow-xs"></canvas>
                        <p class="text-[11px] text-slate-500 mt-1.5">Usap layar menggunakan jari (di HP) atau mouse untuk menandatangani.</p>
                    </div>
                </div>
            </div>

            <div class="mt-7 pt-5 border-t border-sky-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="text-xs text-slate-500 text-center sm:text-left">
                    Waktu kedatangan (check-in) dicatat otomatis saat tombol simpan ditekan.
                </p>
                <button type="submit"
                        class="w-full sm:w-auto px-8 py-3.5 rounded-2xl bg-gradient-to-r from-cyan-500 via-blue-600 to-sky-500 hover:from-cyan-400 hover:via-blue-500 hover:to-sky-400 text-white font-bold text-sm shadow-[0_10px_28px_-6px_rgba(14,165,233,0.65)] hover:shadow-[0_14px_34px_-6px_rgba(6,182,212,0.85)] active:scale-[0.99] transition-all flex items-center justify-center gap-2">
                    <i data-lucide="check-circle" class="w-5 h-5"></i>
                    <span>Simpan &amp; Check-In Tamu</span>
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const video = document.getElementById('webcamVideo');
    const canvas = document.getElementById('webcamCanvas');
    const capturedImg = document.getElementById('capturedPhoto');
    const btnCapture = document.getElementById('btnCapture');
    const btnRetake = document.getElementById('btnRetake');
    const camStatus = document.getElementById('camStatus');
    const fotoInput = document.getElementById('foto_base64');
    const mobileCameraInput = document.getElementById('mobileCameraInput');

    if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
        navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' }, audio: false })
            .then(stream => {
                video.srcObject = stream;
                camStatus.textContent = 'Kamera aktif';
                camStatus.classList.add('text-emerald-600');
            })
            .catch(() => {
                camStatus.textContent = 'Gunakan tombol Kamera HP';
                camStatus.classList.add('text-amber-600');
                btnCapture.disabled = true;
                btnCapture.classList.add('opacity-50', 'cursor-not-allowed');
            });
    } else {
        camStatus.textContent = 'Gunakan tombol Kamera HP';
        btnCapture.disabled = true;
        btnCapture.classList.add('opacity-50', 'cursor-not-allowed');
    }

    const showCapturedPreview = (dataUrl) => {
        fotoInput.value = dataUrl;
        capturedImg.src = dataUrl;
        capturedImg.classList.remove('hidden');
        video.classList.add('hidden');
        btnCapture.classList.add('hidden');
        btnRetake.classList.remove('hidden');
    };

    btnCapture.addEventListener('click', () => {
        if (!video.srcObject) return;
        canvas.width = video.videoWidth || 640;
        canvas.height = video.videoHeight || 480;
        canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
        showCapturedPreview(canvas.toDataURL('image/jpeg', 0.85));
    });

    btnRetake.addEventListener('click', () => {
        fotoInput.value = '';
        capturedImg.classList.add('hidden');
        video.classList.remove('hidden');
        btnRetake.classList.add('hidden');
        btnCapture.classList.remove('hidden');
    });

    if (mobileCameraInput) {
        mobileCameraInput.addEventListener('change', (e) => {
            const file = e.target.files?.[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (ev) => {
                const img = new Image();
                img.onload = () => {
                    const maxW = 900;
                    const scale = Math.min(1, maxW / img.width);
                    canvas.width = Math.round(img.width * scale);
                    canvas.height = Math.round(img.height * scale);
                    canvas.getContext('2d').drawImage(img, 0, 0, canvas.width, canvas.height);
                    showCapturedPreview(canvas.toDataURL('image/jpeg', 0.85));
                    camStatus.textContent = 'Foto HP siap';
                    camStatus.classList.remove('text-amber-600');
                    camStatus.classList.add('text-emerald-600');
                };
                img.src = ev.target.result;
            };
            reader.readAsDataURL(file);
        });
    }

    const sigCanvas = document.getElementById('signaturePad');
    const ctx = sigCanvas.getContext('2d');
    const ttdInput = document.getElementById('ttd_base64');
    const btnClearSig = document.getElementById('btnClearSig');
    let isDrawing = false;
    let hasSigned = false;

    ctx.strokeStyle = '#0f172a';
    ctx.lineWidth = 2.8;
    ctx.lineCap = 'round';
    ctx.lineJoin = 'round';

    const getPos = (e) => {
        const rect = sigCanvas.getBoundingClientRect();
        const clientX = e.touches ? e.touches[0].clientX : e.clientX;
        const clientY = e.touches ? e.touches[0].clientY : e.clientY;
        return {
            x: (clientX - rect.left) * (sigCanvas.width / rect.width),
            y: (clientY - rect.top) * (sigCanvas.height / rect.height)
        };
    };

    const startDraw = (e) => {
        e.preventDefault();
        isDrawing = true;
        hasSigned = true;
        const pos = getPos(e);
        ctx.beginPath();
        ctx.moveTo(pos.x, pos.y);
    };

    const draw = (e) => {
        if (!isDrawing) return;
        e.preventDefault();
        const pos = getPos(e);
        ctx.lineTo(pos.x, pos.y);
        ctx.stroke();
    };

    const stopDraw = () => {
        if (!isDrawing) return;
        isDrawing = false;
        ttdInput.value = sigCanvas.toDataURL('image/png');
    };

    sigCanvas.addEventListener('mousedown', startDraw);
    sigCanvas.addEventListener('mousemove', draw);
    window.addEventListener('mouseup', stopDraw);

    sigCanvas.addEventListener('touchstart', startDraw, { passive: false });
    sigCanvas.addEventListener('touchmove', draw, { passive: false });
    sigCanvas.addEventListener('touchend', stopDraw);

    btnClearSig.addEventListener('click', () => {
        ctx.clearRect(0, 0, sigCanvas.width, sigCanvas.height);
        ttdInput.value = '';
        hasSigned = false;
    });

    document.getElementById('kioskForm').addEventListener('submit', (e) => {
        if (!hasSigned || !ttdInput.value) {
            e.preventDefault();
            alert('Mohon bubuhkan tanda tangan digital Anda terlebih dahulu.');
        }
    });
});
</script>
@endpush
