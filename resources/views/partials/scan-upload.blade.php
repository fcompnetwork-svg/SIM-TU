@php
    $fieldName = $inputName ?? 'file';
    $fieldLabel = $label ?? 'Unggah Berkas Pindaian (PDF / JPG / PNG, maks. 5MB)';
@endphp

<div x-data="scanUploadWidget('{{ $fieldName }}')" class="space-y-2.5">
    <label class="block text-sm font-medium text-slate-700">{{ $fieldLabel }}</label>

    <input type="hidden" name="scanned_temp_file" x-model="scannedTempFile">

    <div class="flex flex-wrap gap-2">
        <!-- Pilih File Standar -->
        <label class="cursor-pointer inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-medium transition">
            <i data-lucide="upload" class="w-4 h-4 text-blue-700"></i>
            <span>Pilih Berkas</span>
            <input type="file" name="{{ $fieldName }}" x-ref="mainFileInput" accept=".pdf,.jpg,.jpeg,.png"
                   @change="onMainFileSelected($event)" class="hidden">
        </label>

        <!-- Kamera HP Langsung -->
        <label class="cursor-pointer inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-blue-200 bg-blue-50 hover:bg-blue-100 text-blue-800 text-xs font-medium transition">
            <i data-lucide="smartphone" class="w-4 h-4"></i>
            <span>Kamera HP</span>
            <input type="file" accept="image/*" capture="environment" @change="onMobileCameraSelected($event)" class="hidden">
        </label>

        <!-- Kamera Live (Webcam / DocCam) -->
        <button type="button" @click="openCameraModal()"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-indigo-200 bg-indigo-50 hover:bg-indigo-100 text-indigo-800 text-xs font-medium transition">
            <i data-lucide="camera" class="w-4 h-4"></i>
            <span>Kamera Live</span>
        </button>

        <!-- Scanner Printer Aktif -->
        <button type="button" @click="openScannerModal()"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-emerald-200 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-medium transition">
            <i data-lucide="printer" class="w-4 h-4"></i>
            <span>Pindai Scanner Printer</span>
        </button>
    </div>

    <!-- Info / Preview Berkas Terpilih -->
    <div x-show="selectedLabel" x-cloak class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-200 text-xs">
        <div class="flex items-center gap-2 min-w-0">
            <i data-lucide="file-check-2" class="w-4 h-4 text-emerald-600 shrink-0"></i>
            <span class="font-medium text-slate-800 truncate" x-text="selectedLabel"></span>
        </div>
        <button type="button" @click="clearSelection()" class="text-red-600 hover:underline font-medium shrink-0">Hapus</button>
    </div>

    <div x-show="previewImageUrl" x-cloak class="mt-2">
        <img :src="previewImageUrl" alt="Pratinjau Pindaian" class="max-h-48 rounded-lg border border-slate-200">
    </div>

    @if(!empty($hasExisting))
        <p class="text-xs text-blue-700">Berkas saat ini sudah terunggah. Pilih/pindai berkas baru jika ingin mengganti.</p>
    @endif

    <!-- Modal Kamera Live -->
    <div x-show="cameraModalOpen" x-cloak class="fixed inset-0 z-50 bg-slate-900/75 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-lg w-full overflow-hidden shadow-2xl">
            <div class="px-5 py-3.5 bg-blue-900 text-white flex items-center justify-between">
                <h3 class="text-sm font-bold flex items-center gap-2">
                    <i data-lucide="camera" class="w-4 h-4"></i>
                    <span>Ambil Foto Surat dari Kamera</span>
                </h3>
                <button type="button" @click="closeCameraModal()" class="text-white/80 hover:text-white">&times;</button>
            </div>
            <div class="p-5 space-y-4">
                <div class="bg-slate-900 rounded-xl overflow-hidden aspect-video flex items-center justify-center">
                    <video x-ref="liveVideo" autoplay playsinline class="w-full h-full object-cover"></video>
                    <canvas x-ref="liveCanvas" class="hidden"></canvas>
                </div>
                <p x-show="cameraError" x-text="cameraError" class="text-xs text-red-600"></p>
                <div class="flex justify-end gap-2">
                    <button type="button" @click="closeCameraModal()" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 text-xs font-medium">Batal</button>
                    <button type="button" @click="captureLivePhoto()" :disabled="!!cameraError"
                            class="px-4 py-2 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-xs font-semibold disabled:opacity-50">
                        Ambil &amp; Gunakan Foto
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Scanner Printer -->
    <div x-show="scannerModalOpen" x-cloak class="fixed inset-0 z-50 bg-slate-900/75 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-lg w-full overflow-hidden shadow-2xl">
            <div class="px-5 py-3.5 bg-blue-900 text-white flex items-center justify-between">
                <h3 class="text-sm font-bold flex items-center gap-2">
                    <i data-lucide="printer" class="w-4 h-4"></i>
                    <span>Pindai dari Scanner Printer Aktif</span>
                </h3>
                <button type="button" @click="scannerModalOpen = false" class="text-white/80 hover:text-white">&times;</button>
            </div>
            <div class="p-5 space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-700">Perangkat Scanner Terdeteksi</span>
                    <button type="button" @click="detectScanners(true)" class="text-xs text-blue-700 hover:underline font-medium">
                        Deteksi Ulang
                    </button>
                </div>

                <div x-show="detecting" class="text-xs text-slate-500 py-3">Mendeteksi printer/scanner aktif di komputer...</div>

                <div x-show="!detecting && scanners.length === 0" class="p-3 rounded-lg bg-amber-50 border border-amber-200 text-amber-800 text-xs">
                    Tidak ada scanner fisik yang terdeteksi aktif di komputer/jaringan ini. Pastikan printer scanner menyala dan driver SANE terhubung, atau gunakan <strong>Kamera HP</strong> / <strong>Pilih Berkas</strong>.
                </div>

                <div x-show="!detecting && scanners.length > 0" class="space-y-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Pilih Scanner</label>
                        <select x-model="selectedScanner" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs bg-white">
                            <template x-for="sc in scanners" :key="sc.id">
                                <option :value="sc.id" x-text="`${sc.name} (${sc.type})`"></option>
                            </template>
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-slate-600 mb-1">Resolusi (DPI)</label>
                            <select x-model="scanDpi" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs bg-white">
                                <option value="150">150 DPI (Cepat)</option>
                                <option value="200">200 DPI (Standar)</option>
                                <option value="300">300 DPI (Tinggi)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-600 mb-1">Mode Warna</label>
                            <select x-model="scanMode" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs bg-white">
                                <option value="Color">Berwarna (Color)</option>
                                <option value="Gray">Hitam Putih (Grayscale)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <p x-show="scannerError" x-text="scannerError" class="text-xs text-red-600"></p>

                <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="scannerModalOpen = false" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 text-xs font-medium">Tutup</button>
                    <button type="button" @click="startScan()" :disabled="scanning || scanners.length === 0"
                            class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold disabled:opacity-50">
                        <span x-show="!scanning">Mulai Pindai</span>
                        <span x-show="scanning">Memindai...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@once
@push('scripts')
<script>
function scanUploadWidget(inputName) {
    return {
        selectedLabel: '',
        previewImageUrl: '',
        scannedTempFile: '',
        cameraModalOpen: false,
        cameraError: '',
        mediaStream: null,
        scannerModalOpen: false,
        detecting: false,
        scanning: false,
        scannerError: '',
        scanners: [],
        selectedScanner: '',
        scanDpi: '200',
        scanMode: 'Color',

        onMainFileSelected(e) {
            const file = e.target.files[0];
            if (!file) return;
            this.scannedTempFile = '';
            this.selectedLabel = file.name + ' (' + Math.round(file.size / 1024) + ' KB)';
            if (file.type.startsWith('image/')) {
                this.previewImageUrl = URL.createObjectURL(file);
            } else {
                this.previewImageUrl = '';
            }
        },

        onMobileCameraSelected(e) {
            const file = e.target.files[0];
            if (!file) return;
            const dt = new DataTransfer();
            dt.items.add(file);
            this.$refs.mainFileInput.files = dt.files;
            this.scannedTempFile = '';
            this.selectedLabel = 'Foto Kamera HP: ' + file.name;
            this.previewImageUrl = URL.createObjectURL(file);
        },

        clearSelection() {
            this.$refs.mainFileInput.value = '';
            this.scannedTempFile = '';
            this.selectedLabel = '';
            this.previewImageUrl = '';
        },

        async openCameraModal() {
            this.cameraError = '';
            this.cameraModalOpen = true;
            await this.$nextTick();

            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                this.cameraError = 'Browser memblokir Kamera Live karena halaman dibuka lewat HTTP non-localhost. Gunakan tombol "Kamera HP" di sebelah kiri, atau akses lewat http://localhost:8000 / HTTPS.';
                return;
            }

            try {
                try {
                    this.mediaStream = await navigator.mediaDevices.getUserMedia({
                        video: { facingMode: { ideal: 'environment' } },
                        audio: false
                    });
                } catch (firstErr) {
                    this.mediaStream = await navigator.mediaDevices.getUserMedia({
                        video: true,
                        audio: false
                    });
                }
                this.$refs.liveVideo.srcObject = this.mediaStream;
                await this.$refs.liveVideo.play();
            } catch (err) {
                if (err.name === 'NotFoundError' || err.name === 'DevicesNotFoundError' || (err.message || '').includes('Requested device not found')) {
                    this.cameraError = 'Tidak ada kamera/webcam yang terpasang di komputer ini. Untuk memotret dari ponsel, buka halaman ini di browser HP lalu gunakan tombol "Kamera HP".';
                } else {
                    this.cameraError = 'Kamera tidak dapat diakses (' + (err.message || 'izin ditolak') + ').';
                }
            }
        },

        closeCameraModal() {
            if (this.mediaStream) {
                this.mediaStream.getTracks().forEach(t => t.stop());
                this.mediaStream = null;
            }
            this.cameraModalOpen = false;
        },

        captureLivePhoto() {
            const video = this.$refs.liveVideo;
            const canvas = this.$refs.liveCanvas;
            if (!video.srcObject) return;
            canvas.width = video.videoWidth || 1280;
            canvas.height = video.videoHeight || 720;
            canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
            canvas.toBlob((blob) => {
                const file = new File([blob], 'pindaian-kamera.jpg', { type: 'image/jpeg' });
                const dt = new DataTransfer();
                dt.items.add(file);
                this.$refs.mainFileInput.files = dt.files;
                this.scannedTempFile = '';
                this.selectedLabel = 'Foto Kamera Live (' + Math.round(file.size / 1024) + ' KB)';
                this.previewImageUrl = URL.createObjectURL(blob);
                this.closeCameraModal();
            }, 'image/jpeg', 0.9);
        },

        async openScannerModal() {
            this.scannerModalOpen = true;
            await this.detectScanners(false);
        },

        async detectScanners(forceRefresh = false) {
            this.detecting = true;
            this.scannerError = '';
            try {
                const url = '{{ route('scanner.detect') }}' + (forceRefresh ? '?refresh=1' : '');
                const res = await fetch(url);
                const data = await res.json();
                this.scanners = data.devices || [];
                if (this.scanners.length > 0) {
                    this.selectedScanner = this.scanners[0].id;
                }
            } catch (e) {
                this.scannerError = 'Gagal memeriksa perangkat scanner.';
            } finally {
                this.detecting = false;
            }
        },

        async startScan() {
            if (!this.selectedScanner) return;
            this.scanning = true;
            this.scannerError = '';
            try {
                const res = await fetch('{{ route('scanner.scan') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        device_id: this.selectedScanner,
                        dpi: parseInt(this.scanDpi, 10),
                        mode: this.scanMode
                    })
                });
                const data = await res.json();
                if (!res.ok || !data.success) {
                    this.scannerError = data.message || 'Gagal melakukan pemindaian.';
                    return;
                }
                this.$refs.mainFileInput.value = '';
                this.scannedTempFile = data.filename;
                this.selectedLabel = 'Hasil Scanner Printer (' + this.scanDpi + ' DPI)';
                this.previewImageUrl = data.preview_url;
                this.scannerModalOpen = false;
            } catch (e) {
                this.scannerError = 'Terjadi kesalahan komunikasi saat memindai.';
            } finally {
                this.scanning = false;
            }
        }
    };
}
</script>
@endpush
@endonce

