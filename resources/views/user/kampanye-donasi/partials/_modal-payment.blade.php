    <!-- Modal Konfirmasi Donasi & Pembayaran Sesuai Mockup & Design System Tokens -->
    @if ($showPaymentModal)
        <div wire:key="payment-modal-{{ $paymentId }}"
            x-data="{
                show: false,
                expiresAt: {{ $paymentExpiresAt ?? (now()->addMinutes(5)->timestamp) }},
                hh: '00',
                mm: '05',
                ss: '00',
                expired: false,
                intervalId: null,
                init() {
                    requestAnimationFrame(() => {
                        this.show = true;
                    });
                    const pad = (n) => String(Math.max(0, n)).padStart(2, '0');
                    const update = () => {
                        const nowSec = Math.floor(Date.now() / 1000);
                        const remaining = this.expiresAt - nowSec;
                        if (remaining <= 0) {
                            this.hh = '00';
                            this.mm = '00';
                            this.ss = '00';
                            if (!this.expired) {
                                this.expired = true;
                                if (this.intervalId) clearInterval(this.intervalId);
                                this.show = false;
                                setTimeout(() => {
                                    $wire.expirePayment();
                                }, 280);
                            }
                            return;
                        }
                        const h = Math.floor(remaining / 3600);
                        const m = Math.floor((remaining % 3600) / 60);
                        const s = remaining % 60;
                        this.hh = pad(h);
                        this.mm = pad(m);
                        this.ss = pad(s);
                    };
                    update();
                    this.intervalId = setInterval(update, 1000);
                },
                closeModal() {
                    if (this.intervalId) clearInterval(this.intervalId);
                    this.show = false;
                    setTimeout(() => {
                        $wire.closePaymentModal();
                    }, 250);
                },
                destroy() {
                    if (this.intervalId) clearInterval(this.intervalId);
                }
            }"
            :class="show ? 'opacity-100' : 'opacity-0'"
            class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-slate-900/60 backdrop-blur-xs transition-opacity duration-300 ease-out overflow-y-auto no-scrollbar [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden">
            <div :class="show ? 'opacity-100 scale-100 translate-y-0' : 'opacity-0 scale-95 translate-y-3'"
                class="bg-layer rounded-[28px] sm:rounded-[32px] max-w-lg w-full p-3.5 sm:p-5 shadow-2xl border border-border space-y-3 sm:space-y-3.5 my-auto max-h-[95vh] overflow-y-auto no-scrollbar [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden text-foreground transition-all duration-300 ease-out transform">

                @if ($paymentStep === 1)
                    <!-- STEP 1: POP-UP SESUAI MOCKUP -->

                    <!-- Header Card: [X] Yayasan Himatun Ayat -->
                    <div class="bg-card rounded-2xl px-4 sm:px-5 py-3.5 sm:py-4 flex items-center gap-4 shadow-2xs border border-border/50">
                        <button type="button" @click="closeModal()" class="text-danger hover:text-red-700 transition cursor-pointer p-0.5 flex items-center justify-center" aria-label="Tutup">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                        <h3 class="text-base sm:text-lg font-bold text-brand-900 tracking-tight">
                            Yayasan Himatun Ayat
                        </h3>
                    </div>

                    <!-- Card 1: Selesaikan pembayaran anda + ID Pembayaran + Timer -->
                    <div class="bg-card rounded-2xl p-4 sm:p-5 shadow-2xs border border-border/50 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 sm:gap-3">
                        <div class="min-w-0">
                            <h4 class="text-sm sm:text-base font-bold text-foreground leading-tight">
                                Selesaikan pembayaran anda
                            </h4>
                            <div class="flex flex-wrap items-center gap-x-1.5 gap-y-1 mt-1.5 text-xs sm:text-sm" x-data="{ copiedId: false }">
                                <span class="text-muted-foreground font-medium whitespace-nowrap">ID Pembayaran:</span>
                                <span class="inline-flex items-center gap-1 whitespace-nowrap">
                                    <span class="font-bold text-foreground font-mono">{{ $paymentId }}</span>
                                    <button type="button"
                                        @click="navigator.clipboard.writeText('{{ $paymentId }}'); copiedId = true; setTimeout(() => copiedId = false, 2000)"
                                        class="text-muted-foreground hover:text-foreground transition p-0.5 cursor-pointer"
                                        title="Salin ID Pembayaran">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2"></path>
                                        </svg>
                                    </button>
                                </span>
                                <span x-show="copiedId" x-cloak class="badge badge-success">Tersalin!</span>
                            </div>
                        </div>

                        <!-- Countdown Timer Badges [00] : [05] : [00] -->
                        <div class="flex items-center gap-1 shrink-0 font-mono text-xs sm:text-sm font-bold text-foreground">
                            <span class="inline-flex items-center justify-center min-w-[28px] sm:min-w-[32px] h-7 sm:h-8 px-1.5 rounded-md bg-brand-700 text-white" x-text="hh">00</span>
                            <span class="text-foreground font-bold">:</span>
                            <span class="inline-flex items-center justify-center min-w-[28px] sm:min-w-[32px] h-7 sm:h-8 px-1.5 rounded-md bg-brand-700 text-white" x-text="mm">05</span>
                            <span class="text-foreground font-bold">:</span>
                            <span class="inline-flex items-center justify-center min-w-[28px] sm:min-w-[32px] h-7 sm:h-8 px-1.5 rounded-md bg-brand-700 text-white" x-text="ss">00</span>
                        </div>
                    </div>

                    <!-- Card 2: Pilih Jenis Pembayaran anda -->
                    <div class="bg-card rounded-2xl p-4 sm:p-5 shadow-2xs border border-border/50 space-y-3.5">
                        <h4 class="text-sm sm:text-base font-bold text-foreground">
                            Pilih Jenis Pembayaran anda
                        </h4>

                        <div class="space-y-2.5">
                            <!-- QRIS -->
                            <button type="button" wire:click="selectMetodePembayaran('QRIS')"
                                class="w-full py-3 sm:py-3.5 px-4 rounded-xl text-center text-xs sm:text-sm font-bold transition border cursor-pointer {{ $metodePembayaran === 'QRIS' ? 'bg-brand-100 border-brand-700 text-brand-800 ring-2 ring-brand-700/25 shadow-xs' : 'bg-brand-50 hover:bg-brand-100 border-brand-200 text-brand-700' }}">
                                QRIS
                            </button>

                            <!-- Transfer Bank -->
                            <button type="button" wire:click="selectMetodePembayaran('Transfer Bank')"
                                class="w-full py-3 sm:py-3.5 px-4 rounded-xl text-center text-xs sm:text-sm font-bold transition border cursor-pointer {{ $metodePembayaran === 'Transfer Bank' ? 'bg-brand-100 border-brand-700 text-brand-800 ring-2 ring-brand-700/25 shadow-xs' : 'bg-brand-50 hover:bg-brand-100 border-brand-200 text-brand-700' }}">
                                Transfer Bank
                            </button>
                        </div>
                    </div>

                    <!-- Card 3: Rincian Pembayaran -->
                    <div class="bg-card rounded-2xl p-4 sm:p-5 shadow-2xs border border-border/50 space-y-2.5">
                        <h4 class="text-sm sm:text-base font-bold text-foreground">
                            Rincian Pembayaran
                        </h4>
                        <div class="space-y-2 text-xs sm:text-sm tabular">
                            <div class="flex items-center justify-between">
                                <span class="text-muted-foreground font-medium">Biaya Donasi</span>
                                <span class="font-bold text-foreground">Rp{{ number_format($currentDonasi?->nominal ?? $selectedNominal, 2, ',', '.') }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-muted-foreground font-medium">Biaya Admin</span>
                                <span class="font-bold text-foreground">Rp0</span>
                            </div>
                        </div>
                    </div>

                    <!-- Card 4: Footer Bar (Total & Tombol Bayar Sekarang) -->
                    <div class="bg-card rounded-2xl p-4 sm:p-5 shadow-2xs border border-border/50 flex items-center justify-between gap-4">
                        <div class="text-base sm:text-lg font-bold text-foreground tabular">
                            Rp{{ number_format($currentDonasi?->nominal ?? $selectedNominal, 2, ',', '.') }}
                        </div>
                        <button type="button" wire:click="payNow"
                            class="btn btn-primary rounded-xl px-6 sm:px-8 py-2.5 sm:py-3 shadow-xs hover:shadow active:scale-95">
                            Bayar Sekarang
                        </button>
                    </div>

                @else
                    <!-- STEP 2: DETAIL INSTRUKSI PEMBAYARAN & UPLOAD BUKTI -->

                    <!-- Header Card Step 2: [<- Kembali] [Yayasan Himatun Ayat] [X] -->
                    <div class="bg-card rounded-2xl px-4 sm:px-5 py-3.5 sm:py-4 flex items-center justify-between gap-2 shadow-2xs border border-border/50">
                        <button type="button" wire:click="backToStepOne"
                            class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-brand-700 hover:underline cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            <span>Kembali</span>
                        </button>
                        <h3 class="text-sm sm:text-base font-bold text-brand-900 text-center flex-1">
                            Instruksi Pembayaran
                        </h3>
                        <button type="button" @click="closeModal()" class="text-danger hover:text-red-700 transition cursor-pointer p-0.5" aria-label="Tutup">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <!-- Card ID & Timer Selesaikan Pembayaran -->
                    <div class="bg-card rounded-2xl p-4 sm:p-5 shadow-2xs border border-border/50 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 sm:gap-3">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-xs text-muted-foreground-1 font-medium whitespace-nowrap">ID Pembayaran:</span>
                                <span class="badge badge-success">{{ $metodePembayaran }}</span>
                            </div>
                            <div class="text-xs sm:text-sm font-bold text-foreground font-mono mt-1 whitespace-nowrap">{{ $paymentId }}</div>
                        </div>

                        <!-- Countdown Timer Badges [00] : [05] : [00] -->
                        <div class="flex items-center gap-1 shrink-0 font-mono text-xs sm:text-sm font-bold text-foreground">
                            <span class="inline-flex items-center justify-center min-w-[28px] sm:min-w-[32px] h-7 sm:h-8 px-1.5 rounded-md bg-brand-700 text-white" x-text="hh">00</span>
                            <span class="text-foreground font-bold">:</span>
                            <span class="inline-flex items-center justify-center min-w-[28px] sm:min-w-[32px] h-7 sm:h-8 px-1.5 rounded-md bg-brand-700 text-white" x-text="mm">05</span>
                            <span class="text-foreground font-bold">:</span>
                            <span class="inline-flex items-center justify-center min-w-[28px] sm:min-w-[32px] h-7 sm:h-8 px-1.5 rounded-md bg-brand-700 text-white" x-text="ss">00</span>
                        </div>
                    </div>

                    <!-- Card Detail Metode Pembayaran -->
                    <div class="bg-card rounded-2xl p-4 sm:p-5 shadow-2xs border border-border/50 space-y-4">
                        @if ($this->virtualAccountDetails['type'] === 'qris')
                            <!-- Tampilan QRIS Dinamis -->
                            <div class="text-center space-y-2.5">
                                <p class="text-xs sm:text-sm font-medium text-muted-foreground-1">
                                    Buka aplikasi pembayaran anda dan scan QR dibawah
                                </p>

                                <div class="p-3 bg-white border border-border rounded-2xl inline-block shadow-xs"
                                    x-data="{
                                        downloading: false,
                                        downloadQrisPng() {
                                            if (this.downloading) return;
                                            this.downloading = true;
                                            const img = new Image();
                                            img.onload = () => {
                                                const canvas = document.createElement('canvas');
                                                const width = 720;
                                                const height = 880;
                                                canvas.width = width;
                                                canvas.height = height;
                                                const ctx = canvas.getContext('2d');

                                                ctx.fillStyle = '#FFFFFF';
                                                ctx.fillRect(0, 0, width, height);

                                                ctx.fillStyle = '#0F172A';
                                                ctx.font = '700 28px sans-serif';
                                                ctx.textAlign = 'center';
                                                ctx.fillText('{{ $this->virtualAccountDetails['atas_nama'] }}', width / 2, 68);

                                                ctx.fillStyle = '#475569';
                                                ctx.font = '600 20px sans-serif';
                                                ctx.fillText('NMID : {{ $this->virtualAccountDetails['nmid'] }} • {{ $this->virtualAccountDetails['tid'] }}', width / 2, 102);

                                                ctx.imageSmoothingEnabled = false;
                                                const qrSize = 560;
                                                ctx.drawImage(img, (width - qrSize) / 2, 130, qrSize, qrSize);

                                                ctx.fillStyle = '#1B4332';
                                                ctx.font = '800 32px sans-serif';
                                                ctx.fillText('Rp {{ number_format($currentDonasi?->nominal ?? $selectedNominal, 0, ',', '.') }}', width / 2, 760);

                                                ctx.fillStyle = '#64748B';
                                                ctx.font = '500 18px monospace';
                                                ctx.fillText('ID Pembayaran: {{ $paymentId }}', width / 2, 800);

                                                const link = document.createElement('a');
                                                link.download = 'QRIS-Yayasan-Himatun-Ayat-{{ $paymentId }}.png';
                                                link.href = canvas.toDataURL('image/png');
                                                document.body.appendChild(link);
                                                link.click();
                                                document.body.removeChild(link);
                                                this.downloading = false;
                                            };
                                            img.onerror = () => {
                                                this.downloading = false;
                                            };
                                            img.src = this.$refs.qrisImg.src;
                                        }
                                    }">
                                    <div class="text-xs font-extrabold text-slate-900 tracking-tight uppercase">
                                        {{ $this->virtualAccountDetails['atas_nama'] }}
                                    </div>
                                    <div class="text-2xs font-semibold text-slate-600 mb-1.5">
                                        NMID : {{ $this->virtualAccountDetails['nmid'] }} • {{ $this->virtualAccountDetails['tid'] }}
                                    </div>
                                    <img x-ref="qrisImg"
                                        src="{{ $this->virtualAccountDetails['qris_image'] }}"
                                        alt="QRIS Dinamis Yayasan Himatun Ayat Bandung"
                                        class="w-44 h-44 mx-auto" />
                                    <div class="mt-2.5 pt-2.5 border-t border-border/70">
                                        <button type="button"
                                            @click="downloadQrisPng()"
                                            class="inline-flex items-center justify-center gap-1.5 w-full py-2 px-3 rounded-xl text-xs font-bold text-brand-700 bg-brand-50 hover:bg-brand-100 border border-brand-200 transition active:scale-95 cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                            </svg>
                                            <span x-text="downloading ? 'Menyiapkan PNG...' : 'Download QRIS (PNG)'">Download QRIS (PNG)</span>
                                        </button>
                                    </div>
                                </div>

                                <div class="text-left space-y-1.5" x-data="{ copiedNominal: false }">
                                    <div class="text-xs font-medium text-muted-foreground-1">
                                        Total Nominal Donasi
                                    </div>
                                    <div class="px-3.5 py-2.5 sm:px-4 sm:py-3 rounded-xl bg-brand-50 border border-brand-200 flex items-center justify-between gap-2">
                                        <span class="text-sm sm:text-base font-extrabold text-brand-900 tabular">
                                            Rp {{ number_format($currentDonasi?->nominal ?? $selectedNominal, 0, ',', '.') }}
                                        </span>
                                        <div class="flex items-center gap-1.5">
                                            <span x-show="copiedNominal" x-cloak class="badge badge-success">Tersalin!</span>
                                            <button type="button"
                                                @click="navigator.clipboard.writeText('{{ (int) round((float) ($currentDonasi?->nominal ?? $selectedNominal)) }}'); copiedNominal = true; setTimeout(() => copiedNominal = false, 2000)"
                                                class="text-brand-700 hover:text-brand-900 transition p-1 rounded-lg hover:bg-brand-100/70 cursor-pointer"
                                                title="Salin Nominal Donasi"
                                                aria-label="Salin Nominal Donasi">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <rect x="9" y="9" width="11" height="11" rx="2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></rect>
                                                    <path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <!-- Tampilan Transfer Bank BRI / BCA -->
                            <div class="space-y-3" x-data="{ copiedRek: false, copiedNominal: false }">
                                <div class="flex items-center justify-between border-b border-border pb-2">
                                    <span class="text-xs font-semibold text-muted-foreground-1">Bank Tujuan:</span>
                                    <span class="badge badge-success">
                                        {{ $this->virtualAccountDetails['bank'] }}
                                    </span>
                                </div>

                                <div class="p-4 rounded-xl bg-brand-50 border border-brand-200 space-y-1">
                                    <div class="text-xs text-muted-foreground-1 font-medium">Nomor Rekening Resmi:</div>
                                    <div class="flex items-center justify-between gap-2">
                                        <div class="text-base sm:text-lg font-mono font-bold text-brand-900 tracking-wider">
                                            {{ $this->virtualAccountDetails['va_number'] }}
                                        </div>
                                        <button type="button"
                                            @click="navigator.clipboard.writeText('{{ $this->virtualAccountDetails['va_number'] }}'); copiedRek = true; setTimeout(() => copiedRek = false, 2000)"
                                            class="btn btn-secondary btn-sm bg-white">
                                            <span x-show="!copiedRek">Salin</span>
                                            <span x-show="copiedRek" class="text-brand-700 font-bold">Tersalin!</span>
                                        </button>
                                    </div>
                                    <div class="text-2xs text-muted-foreground-1">
                                        Atas Nama: <strong class="text-foreground">{{ $this->virtualAccountDetails['atas_nama'] }}</strong>
                                    </div>
                                </div>

                                <div class="text-left space-y-1.5">
                                    <div class="text-xs font-medium text-muted-foreground-1">
                                        Total Nominal Donasi
                                    </div>
                                    <div class="px-3.5 py-2.5 sm:px-4 sm:py-3 rounded-xl bg-brand-50 border border-brand-200 flex items-center justify-between gap-2">
                                        <span class="text-sm sm:text-base font-extrabold text-brand-900 tabular">
                                            Rp {{ number_format($currentDonasi?->nominal ?? $selectedNominal, 0, ',', '.') }}
                                        </span>
                                        <div class="flex items-center gap-1.5">
                                            <span x-show="copiedNominal" x-cloak class="badge badge-success">Tersalin!</span>
                                            <button type="button"
                                                @click="navigator.clipboard.writeText('{{ (int) round((float) ($currentDonasi?->nominal ?? $selectedNominal)) }}'); copiedNominal = true; setTimeout(() => copiedNominal = false, 2000)"
                                                class="text-brand-700 hover:text-brand-900 transition p-1 rounded-lg hover:bg-brand-100/70 cursor-pointer"
                                                title="Salin Nominal Donasi"
                                                aria-label="Salin Nominal Donasi">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <rect x="9" y="9" width="11" height="11" rx="2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></rect>
                                                    <path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Petunjuk Pembayaran -->
                        <div class="pt-2 border-t border-border">
                            <div class="text-xs font-bold text-foreground mb-2">Petunjuk Pembayaran:</div>
                            <ol class="space-y-1.5 text-xs text-muted-foreground-1 list-decimal list-inside pl-1">
                                @foreach ($this->virtualAccountDetails['cara_bayar'] as $step)
                                    <li>{{ $step }}</li>
                                @endforeach
                            </ol>
                        </div>
                    </div>

                    <!-- Card Form Upload Bukti Transfer & Konfirmasi -->
                    <div wire:key="receipt-upload-{{ $currentDonasi->id }}"
                        class="bg-card rounded-2xl p-4 sm:p-5 shadow-2xs border border-border/50 space-y-3.5"
                        data-receipt-authorization="{{ route('donasi.bukti-transfer.upload', $currentDonasi) }}"
                        x-data="{
                            fileName: '',
                            previewUrl: '',
                            uploadedReference: '',
                            uploading: false,
                            submitting: false,
                            uploadError: '',
                            setPreview(file) {
                                if (this.previewUrl) {
                                    URL.revokeObjectURL(this.previewUrl);
                                    this.previewUrl = '';
                                }
                                if (file && file.type.startsWith('image/')) {
                                    this.previewUrl = URL.createObjectURL(file);
                                }
                            },
                            destroy() {
                                if (this.previewUrl) {
                                    URL.revokeObjectURL(this.previewUrl);
                                }
                            },
                            async handleFileSelect(event) {
                                const file = event.target.files?.[0];
                                if (!file) {
                                    this.fileName = '';
                                    this.setPreview(null);
                                    this.uploadedReference = '';
                                    this.uploadError = '';
                                    return;
                                }
                                this.fileName = file.name;
                                this.setPreview(file);
                                this.uploadedReference = '';
                                this.uploadError = '';
                                this.uploading = true;
                                try {
                                    const { reference } = await window.uploadCloudinaryImage(file, this.$root.dataset.receiptAuthorization);
                                    this.uploadedReference = reference;
                                } catch (error) {
                                    this.uploadError = error instanceof TypeError ? 'Koneksi unggah terputus. Coba lagi.' : error.message;
                                } finally {
                                    this.uploading = false;
                                }
                            },
                            async sendReceipt() {
                                if (this.uploading || this.submitting) return;
                                const file = this.$refs.receiptFile?.files?.[0];
                                if (!this.uploadedReference && !file) {
                                    this.uploadError = 'Wajib mengunggah foto atau screenshot bukti transfer untuk menyelesaikan pembayaran.';
                                    return;
                                }
                                this.uploadError = '';
                                try {
                                    if (!this.uploadedReference && file) {
                                        this.uploading = true;
                                        const { reference } = await window.uploadCloudinaryImage(file, this.$root.dataset.receiptAuthorization);
                                        this.uploadedReference = reference;
                                        this.uploading = false;
                                    }
                                    this.submitting = true;
                                    await this.$wire.uploadBuktiTransfer(this.uploadedReference);
                                } catch (error) {
                                    this.uploadError = error instanceof TypeError ? 'Koneksi unggah terputus. Coba lagi.' : error.message;
                                } finally {
                                    this.uploading = false;
                                    this.submitting = false;
                                }
                            }
                        }">
                        <label class="form-label text-xs font-bold mb-0">
                            Upload Bukti Transfer <span class="text-danger">*</span>
                        </label>

                        <div class="relative border-2 border-dashed {{ $errors->has('buktiTransfer') ? 'border-danger bg-red-50/40' : 'border-brand-300 hover:border-brand-500 bg-brand-50/50' }} rounded-xl p-4 text-center transition overflow-hidden"
                            :class="uploading ? 'border-brand-500 bg-brand-50/80 pointer-events-none' : (uploadedReference ? 'border-brand-600 bg-brand-50/70' : '')">
                            <input type="file" x-ref="receiptFile" accept="image/jpeg,image/png,image/webp"
                                @change="handleFileSelect($event)" :disabled="uploading || submitting"
                                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" />

                            <!-- State 1: Sedang Mengunggah (Preview + Loading Overlay di dalam field upload) -->
                            <div x-show="uploading" x-cloak class="space-y-2 py-0.5">
                                <template x-if="previewUrl">
                                    <div class="relative inline-block mx-auto">
                                        <img :src="previewUrl" alt="Pratinjau bukti transfer"
                                            class="max-h-36 mx-auto rounded-xl object-contain border border-brand-200 bg-white opacity-45" />
                                        <div class="absolute inset-0 flex items-center justify-center">
                                            <div class="p-2 rounded-full bg-white/90 shadow-sm">
                                                <svg class="w-6 h-6 animate-spin text-brand-700" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3.5"></circle>
                                                    <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                                <template x-if="!previewUrl">
                                    <svg class="w-6 h-6 mx-auto animate-spin text-brand-700" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3.5"></circle>
                                        <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                                    </svg>
                                </template>
                                <p class="text-xs font-bold text-brand-800 break-all" x-text="`Mengunggah ${fileName}...`">
                                    Mengunggah bukti transfer...
                                </p>
                                <div class="w-40 max-w-full h-1.5 mx-auto rounded-full bg-brand-200 overflow-hidden">
                                    <div class="h-full w-2/3 rounded-full bg-brand-700 animate-pulse"></div>
                                </div>
                            </div>

                            <!-- State 2: Berhasil Diunggah (Tampilkan Preview Gambar + Status Sukses) -->
                            <div x-show="!uploading && uploadedReference" x-cloak class="space-y-2">
                                <template x-if="previewUrl">
                                    <div class="relative inline-block mx-auto">
                                        <img :src="previewUrl" alt="Pratinjau bukti transfer"
                                            class="max-h-36 mx-auto rounded-xl object-contain border border-brand-200 bg-white shadow-2xs" />
                                        <span class="absolute -top-2 -right-2 w-6 h-6 rounded-full bg-brand-700 text-white flex items-center justify-center shadow-xs">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </span>
                                    </div>
                                </template>
                                <div class="space-y-0.5">
                                    <p class="text-xs font-bold text-brand-900 break-all" x-text="fileName"></p>
                                    <p class="text-2xs font-medium text-brand-700">Bukti berhasil diunggah • Klik untuk ganti foto</p>
                                </div>
                            </div>

                            <!-- State 3: Default / Belum Pilih File -->
                            <div x-show="!uploading && !uploadedReference" class="space-y-1">
                                <svg class="w-6 h-6 mx-auto text-brand-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2 2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <p class="text-xs font-medium text-foreground break-all" x-text="fileName || 'Klik atau seret foto bukti transfer di sini (JPG/PNG/WebP, maks. 5 MB)'">
                                    Klik atau seret foto bukti transfer di sini (JPG/PNG/WebP, maks. 5 MB)
                                </p>
                            </div>
                        </div>

                        <p class="form-error" role="alert" x-show="uploadError" x-text="uploadError" x-cloak></p>
                        @error('buktiTransfer')
                            <p class="form-error">{{ $message }}</p>
                        @enderror

                        <!-- Tombol Aksi Step 2 -->
                        <div class="pt-1">
                            <button type="button" @click="sendReceipt()" :disabled="uploading || submitting"
                                class="btn btn-primary rounded-xl w-full py-3 text-xs sm:text-sm font-bold shadow-sm transition cursor-pointer disabled:opacity-75 disabled:cursor-not-allowed">
                                <span x-show="!uploading && !submitting">Saya Sudah Bayar / Selesai</span>
                                <span x-show="uploading || submitting" x-cloak class="inline-flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3.5"></circle>
                                        <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                                    </svg>
                                    <span x-text="uploading ? 'Mengunggah Bukti...' : 'Menyimpan Donasi...'">Mengunggah Bukti...</span>
                                </span>
                            </button>
                        </div>
                    </div>

                @endif

            </div>
        </div>
    @endif
