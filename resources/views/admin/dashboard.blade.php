@extends('layouts.admin')

@section('title', 'Dashboard - Admin Panel Himatun Ayat')
@section('breadcrumb', 'Dashboard')

@section('content')
@php
    $initialPengajuanItems = ($pengajuanMenunggu ?? collect())->take(3)->values()->map(function ($item) use ($bentrokPengajuanIds) {
        return [
            'id' => $item->id,
            'nama_pemohon' => $item->nama_pemohon,
            'jenis_kegiatan' => $item->jenis_kegiatan,
            'tanggal_short' => $item->tanggal ? $item->tanggal->format('d M Y') : '-',
            'tanggal_label' => $item->tanggal ? $item->tanggal->translatedFormat('d F Y') : '-',
            'waktu' => $item->waktu,
            'created_at_title' => $item->created_at ? $item->created_at->format('d M Y, H:i').' WIB' : '-',
            'created_at_human' => $item->created_at ? $item->created_at->diffForHumans() : 'Baru saja',
            'is_bentrok' => in_array($item->id, $bentrokPengajuanIds ?? [], true),
        ];
    })->all();
@endphp
<div class="space-y-4 pb-12"
     x-data="{
         summary: @js($summary),
         pengajuanItems: @js($initialPengajuanItems),
         pengajuanCount: {{ (int) ($pengajuanMenunggu?->count() ?? 0) }},
         activities: @js($recentActivities ?? []),
         setujuiModalOpen: false,
         selectedPengajuan: {},
         pendingPengajuan: null,
         formatRupiah(val) {
             return 'Rp' + new Intl.NumberFormat('id-ID').format(Math.round(Number(val || 0)));
         },
         formatNumber(val) {
             return new Intl.NumberFormat('id-ID').format(Number(val || 0));
         },
         badgeIconBg(color) {
             if (color === 'amber') return 'bg-amber-100 text-amber-700';
             if (color === 'emerald') return 'bg-emerald-100 text-emerald-700';
             if (color === 'blue') return 'bg-blue-100 text-blue-700';
             return 'bg-purple-100 text-purple-700';
         },
         badgePillBg(color) {
             if (color === 'amber') return 'bg-amber-100 text-amber-800';
             if (color === 'emerald') return 'bg-emerald-100 text-emerald-800';
             if (color === 'blue') return 'bg-blue-100 text-blue-800';
             return 'bg-purple-100 text-purple-800';
         },
         applyDashboardData(detail) {
             if (!detail) return;
             if (detail.summary) this.summary = detail.summary;
             if (Array.isArray(detail.recentActivities)) this.activities = detail.recentActivities;
             if (Array.isArray(detail.pengajuanMenunggu)) {
                 if (this.setujuiModalOpen) {
                     this.pendingPengajuan = {
                         items: detail.pengajuanMenunggu,
                         count: Number(detail.pengajuanMenungguCount ?? detail.pengajuanMenunggu.length)
                     };
                 } else {
                     this.pengajuanItems = detail.pengajuanMenunggu;
                     this.pengajuanCount = Number(detail.pengajuanMenungguCount ?? detail.pengajuanMenunggu.length);
                 }
             }
         },
         closeSetujuiModal() {
             this.setujuiModalOpen = false;
             if (this.pendingPengajuan) {
                 this.pengajuanItems = this.pendingPengajuan.items;
                 this.pengajuanCount = this.pendingPengajuan.count;
                 this.pendingPengajuan = null;
             }
         }
     }"
     @admin:realtime-dashboard.window="applyDashboardData($event.detail)">
    <!-- Top Header & Export Action Buttons -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-brand-900">Ringkasan Dashboard</h1>
            <p class="text-xs text-muted-foreground-1 mt-0.5">Selamat datang kembali, Admin. Berikut ringkasan aktivitas hari ini.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.dashboard.export.pdf') }}"
               class="btn btn-secondary rounded-xl px-3.5 py-2 text-xs font-semibold shadow-2xs hover:border-brand-200 hover:bg-brand-50/50 active:scale-[0.98] transition-all duration-150 cursor-pointer">
                <svg class="w-4 h-4 text-danger shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                </svg>
                <span>Ekspor PDF</span>
            </a>
            <a href="{{ route('admin.dashboard.export.excel') }}"
               class="btn btn-secondary rounded-xl px-3.5 py-2 text-xs font-semibold shadow-2xs hover:border-brand-200 hover:bg-brand-50/50 active:scale-[0.98] transition-all duration-150 cursor-pointer">
                <svg class="w-4 h-4 text-brand-700 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 01-1.125-1.125M3.375 19.5h7.5c.621 0 1.125-.504 1.125-1.125m-9.75 0V5.625m0 12.75v-1.5c0-.621.504-1.125 1.125-1.125m18.375 2.625c.621 0 1.125-.504 1.125-1.125V5.625m-1.125 13.875h-7.5c-.621 0-1.125-.504-1.125-1.125m9.75 0v-1.5c0-.621-.504-1.125-1.125-1.125m0 0h-7.5m7.5 0V5.625m-19.5 0A1.125 1.125 0 014.5 4.5h15a1.125 1.125 0 011.125 1.125v10.5m-16.125-10.5h16.125" />
                </svg>
                <span>Ekspor Excel</span>
            </a>
        </div>
    </div>

    <!-- 3 Stat Cards (Sesuai Desain Tangkapan Layar: Badge Ikon Tumpang Tindih di Kanan Atas) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5 pt-1">
        <!-- Card 1: TOTAL DONASI BULAN INI -->
        <div class="relative bg-card rounded-2xl p-4 sm:p-5 border border-brand-100 dark:border-brand-900 shadow-2xs flex flex-col justify-between overflow-hidden">
            <!-- Overlapping Icon Badge (Lingkaran Besar sesuai Gambar 2) -->
            <div class="absolute -top-4 -right-4 w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-brand-100 dark:bg-brand-900 flex items-center justify-center shadow-xs">
                <!-- Ikon Dompet (Wallet) -->
                <svg class="w-8 h-8 sm:w-9 sm:h-9 text-brand-900 dark:text-brand-200" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a2.25 2.25 0 00-2.25-2.25H15a3 3 0 11-6 0H5.25A2.25 2.25 0 003 12m18 0v6a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 9m18 0V6a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 6v3" />
                </svg>
            </div>
            <div>
                <span class="block pr-16 sm:pr-20 text-2xs font-bold uppercase tracking-wider text-muted-foreground-1 leading-tight">TOTAL DONASI BULAN INI</span>
                <div class="mt-1.5 sm:mt-2">
                    <span class="text-2xl sm:text-3xl font-extrabold tracking-tight text-foreground tabular"
                          x-text="formatRupiah(summary.total_donasi_bulan_ini)">
                        Rp{{ number_format($summary['total_donasi_bulan_ini'], 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Card 2: TOTAL ANAK ASUH AKTIF -->
        <div class="relative bg-card rounded-2xl p-4 sm:p-5 border border-brand-100 dark:border-brand-900 shadow-2xs flex flex-col justify-between overflow-hidden">
            <!-- Overlapping Icon Badge (Lingkaran Besar sesuai Gambar 2) -->
            <div class="absolute -top-4 -right-4 w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-brand-100 dark:bg-brand-900 flex items-center justify-center shadow-xs">
                <svg class="w-8 h-8 sm:w-9 sm:h-9 text-brand-900 dark:text-brand-200" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 00-.491 6.347A48.62 48.62 0 0112 20.904a48.62 48.62 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.636 50.636 0 00-2.658-.813A59.906 59.906 0 0112 3.493a59.903 59.903 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-5.25 6.557c0 1.455.517 2.822 1.407 3.896" />
                </svg>
            </div>
            <div>
                <span class="block pr-16 sm:pr-20 text-2xs font-bold uppercase tracking-wider text-muted-foreground-1 leading-tight">TOTAL ANAK ASUH AKTIF</span>
                <div class="mt-1.5 sm:mt-2 flex items-baseline gap-1.5">
                    <span class="text-2xl sm:text-3xl font-extrabold tracking-tight text-foreground tabular"
                          x-text="formatNumber(summary.total_anak_asuh_aktif)">
                        {{ number_format($summary['total_anak_asuh_aktif'], 0, ',', '.') }}
                    </span>
                    <span class="text-xs sm:text-sm font-semibold text-muted-foreground-2">Santri</span>
                </div>
            </div>
        </div>

        <!-- Card 3: KAMPANYE AKTIF -->
        <div class="relative bg-card rounded-2xl p-4 sm:p-5 border border-brand-100 dark:border-brand-900 shadow-2xs flex flex-col justify-between overflow-hidden">
            <!-- Overlapping Icon Badge (Lingkaran Besar sesuai Gambar 2) -->
            <div class="absolute -top-4 -right-4 w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-brand-100 dark:bg-brand-900 flex items-center justify-center shadow-xs">
                <!-- Ikon Tangan Memegang Hati (sesuai Gambar 2) -->
                <svg class="w-8 h-8 sm:w-9 sm:h-9 text-brand-900 dark:text-brand-200" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 14h2a2 2 0 1 0 0-4h-3c-.6 0-1.1.2-1.4.6L3 16" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="m7 20 1.6-1.4c.3-.4.8-.6 1.4-.6h4c1.1 0 2.1-.4 2.8-1.2l4.6-4.4a2 2 0 0 0-2.75-2.91l-4.2 3.9" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="m2 15 6 6" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.5c.7-.7 1.5-1.6 1.5-2.7A2.73 2.73 0 0 0 16 4a2.78 2.78 0 0 0-5 1.8c0 1.2.8 2 1.5 2.8L16 12Z" />
                </svg>
            </div>
            <div>
                <span class="block pr-16 sm:pr-20 text-2xs font-bold uppercase tracking-wider text-muted-foreground-1 leading-tight">KAMPANYE AKTIF</span>
                <div class="mt-1.5 sm:mt-2 flex items-baseline gap-1.5">
                    <span class="text-2xl sm:text-3xl font-extrabold tracking-tight text-foreground tabular"
                          x-text="summary.kampanye_aktif">
                        {{ $summary['kampanye_aktif'] }}
                    </span>
                    <span class="text-xs sm:text-sm font-semibold text-muted-foreground-2">Program</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Widget Notifikasi Pengajuan Kunjungan / Agenda Baru (Live) -->
    <div x-show="pengajuanItems.length > 0"
         @if(empty($initialPengajuanItems)) x-cloak @endif
         class="rounded-2xl border border-warning/40 bg-warning-soft/40 p-4 sm:p-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-warning/20">
            <div class="flex items-center gap-2.5">
                <span class="flex size-8 shrink-0 items-center justify-center rounded-xl bg-warning text-white font-bold text-xs"
                      x-text="pengajuanCount">
                    {{ $pengajuanMenunggu?->count() ?? 0 }}
                </span>
                <div>
                    <h2 class="text-sm sm:text-base font-bold text-foreground leading-tight">Pengajuan Jadwal & Kunjungan Menunggu ACC</h2>
                    <p class="text-xs text-muted-foreground-1">Ada calon donatur/komunitas yang mengajukan agenda kunjungan baru ke yayasan.</p>
                </div>
            </div>
            <a href="{{ route('admin.pengajuan-kegiatan.index', ['status' => 'menunggu']) }}"
               class="btn btn-secondary rounded-xl px-3.5 py-2 text-xs font-semibold shadow-2xs hover:border-brand-200 hover:bg-brand-50/50 active:scale-[0.98] transition-all duration-150 self-start sm:self-auto">
                <span>Lihat Semua Pengajuan</span>
                <svg class="w-3.5 h-3.5 text-brand-700 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.25" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>

        <div class="mt-3 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-2.5">
            <template x-for="item in pengajuanItems" :key="item.id">
                <div class="bg-card rounded-xl p-3 border border-border shadow-2xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between text-2xs text-muted-foreground-1 mb-1">
                            <span class="font-semibold text-warning" x-text="item.jenis_kegiatan"></span>
                            <span class="tabular font-medium text-brand-900" :title="item.created_at_title">
                                Diajukan: <span x-text="item.created_at_human"></span>
                            </span>
                        </div>
                        <p class="font-bold text-xs text-foreground truncate" x-text="item.nama_pemohon"></p>
                        <p class="text-[11px] text-muted-foreground-1 mt-0.5 line-clamp-1">
                            Jadwal: <span x-text="item.tanggal_short + ' (' + item.waktu + ')'"></span>
                        </p>
                    </div>
                    <div class="mt-3 pt-2 border-t border-border flex items-center justify-between">
                        <span class="text-2xs text-muted-foreground-1" x-text="item.waktu"></span>
                        <template x-if="item.is_bentrok">
                            <span class="text-2xs font-semibold text-danger" title="Jam kegiatan bentrok atau kurang dari jeda 1 jam">
                                Bentrok Jam
                            </span>
                        </template>
                        <template x-if="!item.is_bentrok">
                            <button type="button"
                                    @click="selectedPengajuan = { id: item.id, nama_pemohon: item.nama_pemohon, jenis_kegiatan: item.jenis_kegiatan, tanggal_label: item.tanggal_label, waktu: item.waktu }; setujuiModalOpen = true"
                                    class="inline-flex items-center gap-1 rounded-lg bg-brand-700 px-2.5 py-1 text-2xs font-semibold text-white hover:bg-brand-800 shadow-2xs active:scale-95 transition-all duration-150 cursor-pointer">
                                <svg class="w-3 h-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                </svg>
                                <span>Setujui (ACC)</span>
                            </button>
                        </template>
                    </div>
                </div>
            </template>
        </div>

        <!-- Modal Konfirmasi ACC dari Widget Dashboard -->
        <div x-show="setujuiModalOpen" x-cloak
             class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs"
             @click.self="closeSetujuiModal()"
             @keydown.escape.window="if (setujuiModalOpen) closeSetujuiModal()">
            <div class="relative w-full max-w-md rounded-3xl bg-card border border-border p-6 sm:p-7 shadow-2xl space-y-5">
                <div class="flex items-start gap-3.5">
                    <div class="flex size-11 shrink-0 items-center justify-center rounded-2xl bg-brand-100 text-brand-700">
                        <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <h3 class="text-lg font-extrabold text-foreground leading-snug">Setujui Pengajuan Kegiatan?</h3>
                        <p class="mt-1 text-xs leading-relaxed text-muted-foreground-1">
                            Agenda yang disetujui (ACC) akan langsung diterbitkan ke <strong>Kalender Kegiatan publik</strong>.
                        </p>
                    </div>
                </div>

                <div class="rounded-2xl border border-brand-200/80 bg-brand-50/70 p-4 space-y-2 text-xs">
                    <div class="flex justify-between gap-3">
                        <span class="text-muted-foreground-1">Pemohon</span>
                        <span class="font-bold text-foreground text-right" x-text="selectedPengajuan.nama_pemohon"></span>
                    </div>
                    <div class="flex justify-between gap-3">
                        <span class="text-muted-foreground-1">Kegiatan</span>
                        <span class="font-bold text-brand-900 text-right" x-text="selectedPengajuan.jenis_kegiatan"></span>
                    </div>
                    <div class="flex justify-between gap-3">
                        <span class="text-muted-foreground-1">Jadwal</span>
                        <span class="font-bold text-foreground text-right" x-text="(selectedPengajuan.tanggal_label || '') + ' (' + (selectedPengajuan.waktu || '') + ')'"></span>
                    </div>
                </div>

                <form :action="'{{ route('admin.pengajuan-kegiatan.index') }}/' + selectedPengajuan.id + '/setujui'" method="POST" class="flex items-center justify-end gap-2.5 pt-1">
                    @csrf
                    <button type="button" @click="closeSetujuiModal()" class="btn btn-secondary rounded-xl px-4 py-2 text-xs font-semibold active:scale-[0.98] transition-all duration-150 cursor-pointer">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-xl px-4 py-2 text-xs font-semibold shadow-sm hover:shadow-md active:scale-[0.98] transition-all duration-150 cursor-pointer">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        <span>Ya, Setujui (ACC)</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- BARIS 2: VISUALISASI ANALITIK (AREA CHART 8 COLS & DONUT CHART 4 COLS)     -->
    <!-- ========================================================================= -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 pt-2">
        <!-- 1. Area Chart: Tren Pertumbuhan Donasi (8 Kolom) -->
        <div class="lg:col-span-8 bg-card rounded-2xl p-4 sm:p-6 border border-border shadow-2xs flex flex-col justify-between"
             x-data="donationTrendChart(@js($chartData))">
            <div>
                <!-- Header Card & Preline UI Filter Dropdown -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-border-line-1">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-brand-600 animate-pulse"></span>
                            <h2 class="text-base sm:text-lg font-bold text-foreground tracking-tight">Tren Pertumbuhan Donasi</h2>
                        </div>
                        <p class="text-xs text-muted-foreground-1 mt-0.5">Analisis realisasi akumulasi dana donasi dan jumlah partisipasi donatur</p>
                    </div>

                    <!-- Filter Rentang Waktu (Preline UI Dropdown + Alpine.js) -->
                    <div class="hs-dropdown relative inline-flex [--placement:bottom-right]">
                        <button id="hs-chart-period-dropdown" 
                                type="button" 
                                class="hs-dropdown-toggle btn btn-secondary rounded-xl px-3 py-1.5 text-xs font-semibold cursor-pointer"
                                aria-haspopup="menu" 
                                aria-expanded="false" 
                                aria-controls="hs-chart-period-menu">
                            <svg class="w-3.5 h-3.5 text-brand-700 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.253M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                            </svg>
                            <span x-text="activeMetrics.label">6 Bulan Terakhir</span>
                            <svg class="w-3.5 h-3.5 text-muted-foreground hs-dropdown-open:rotate-180 transition-transform duration-150 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>

                        <div id="hs-chart-period-menu" 
                             class="hs-dropdown-menu hs-dropdown-open:opacity-100 hidden mt-2 min-w-44 rounded-xl border border-border bg-dropdown p-1.5 opacity-0 shadow-lg transition-[opacity,margin] duration z-30" 
                             role="menu" 
                             aria-labelledby="hs-chart-period-dropdown">
                            <button type="button" 
                                    @click="changePeriod('6m')" 
                                    :class="currentPeriod === '6m' ? 'bg-brand-50 text-brand-800 font-bold' : 'text-foreground hover:bg-muted'"
                                    class="w-full flex items-center justify-between px-3 py-2 rounded-lg text-xs transition cursor-pointer">
                                <span>6 Bulan Terakhir</span>
                                <span x-show="currentPeriod === '6m'" class="text-brand-700">✓</span>
                            </button>
                            <button type="button" 
                                    @click="changePeriod('30d')" 
                                    :class="currentPeriod === '30d' ? 'bg-brand-50 text-brand-800 font-bold' : 'text-foreground hover:bg-muted'"
                                    class="w-full flex items-center justify-between px-3 py-2 rounded-lg text-xs transition cursor-pointer">
                                <span>30 Hari Terakhir</span>
                                <span x-show="currentPeriod === '30d'" class="text-brand-700">✓</span>
                            </button>
                            <button type="button" 
                                    @click="changePeriod('1y')" 
                                    :class="currentPeriod === '1y' ? 'bg-brand-50 text-brand-800 font-bold' : 'text-foreground hover:bg-muted'"
                                    class="w-full flex items-center justify-between px-3 py-2 rounded-lg text-xs transition cursor-pointer">
                                <span>Tahun {{ now()->year }}</span>
                                <span x-show="currentPeriod === '1y'" class="text-brand-700">✓</span>
                            </button>
                            <button type="button" 
                                    @click="changePeriod('prev_1y')" 
                                    :class="currentPeriod === 'prev_1y' ? 'bg-brand-50 text-brand-800 font-bold' : 'text-foreground hover:bg-muted'"
                                    class="w-full flex items-center justify-between px-3 py-2 rounded-lg text-xs transition cursor-pointer">
                                <span>Tahun {{ now()->year - 1 }}</span>
                                <span x-show="currentPeriod === 'prev_1y'" class="text-brand-700">✓</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Highlight Metrics Ribbon -->
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 pt-3.5 pb-2">
                    <div class="p-3 rounded-xl bg-muted/60 border border-border-line-1">
                        <span class="text-[11px] font-semibold text-muted-foreground uppercase tracking-wider block">Total Realisasi Periode Ini</span>
                        <span class="text-lg sm:text-xl font-extrabold text-brand-900 dark:text-brand-200 block mt-0.5"
                              x-text="'Rp' + new Intl.NumberFormat('id-ID').format(activeMetrics.total_nominal)">
                            Rp{{ number_format($chartData['6m']['total_nominal'], 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="p-3 rounded-xl bg-muted/60 border border-border-line-1">
                        <span class="text-[11px] font-semibold text-muted-foreground uppercase tracking-wider block">Total Partisipasi</span>
                        <div class="flex items-baseline gap-1 mt-0.5">
                            <span class="text-lg sm:text-xl font-extrabold text-foreground"
                                  x-text="activeMetrics.total_donatur">
                                {{ $chartData['6m']['total_donatur'] }}
                            </span>
                            <span class="text-xs font-semibold text-muted-foreground">Donatur</span>
                        </div>
                    </div>
                    <div class="col-span-2 sm:col-span-1 p-3 rounded-xl bg-emerald-50/70 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800/40">
                        <span class="text-[11px] font-semibold text-emerald-800 dark:text-emerald-300 uppercase tracking-wider block">Status Penyaluran</span>
                        <div class="flex items-center gap-1.5 mt-1 text-xs font-bold text-emerald-700 dark:text-emerald-400">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            <span>100% Tersalurkan Amanah</span>
                        </div>
                    </div>
                </div>

                <!-- Chart Canvas Container -->
                <div class="mt-2 min-h-[290px] relative">
                    <div x-ref="chartContainer" class="w-full"></div>
                </div>
            </div>

            <!-- Footer Keterangan Chart -->
            <div class="pt-3 border-t border-border-line-1 flex items-center justify-between text-[11px] text-muted-foreground">
                <span class="flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-brand-700"></span> Area hijau: Nominal dana donasi
                    <span class="w-2 h-2 rounded-full bg-slate-400 ml-2"></span> Bar abu-abu: Jumlah donatur
                </span>
                <span class="font-medium text-muted-foreground-1 hidden sm:inline">Diperbarui otomatis dari transaksi terverifikasi</span>
            </div>
        </div>

        <!-- 2. Aktivitas & Log Masuk (4 Kolom — Ditukar Posisi ke Kanan Atas) -->
        <div class="lg:col-span-4 bg-card rounded-2xl p-4 sm:p-5 border border-border shadow-2xs flex flex-col justify-between space-y-3.5">
            <div class="space-y-3.5">
                <!-- Header Card Aktivitas -->
                <div class="flex items-center justify-between pb-3 border-b border-border-line-1">
                    <div>
                        <h2 class="text-base font-bold text-foreground tracking-tight">Aktivitas & Log Masuk</h2>
                        <p class="text-xs text-muted-foreground-1 mt-0.5">Pemantauan lintas modul sistem yayasan</p>
                    </div>
                    <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-brand-50 border border-brand-200 text-[11px] font-bold text-brand-700">
                        <span class="w-1.5 h-1.5 rounded-full bg-brand-600 animate-ping"></span>
                        <span>Live</span>
                    </div>
                </div>

                <!-- List Aktivitas Terbaru (Live Reactive) -->
                <div class="space-y-2.5 max-h-[370px] overflow-y-auto pr-0.5">
                    <template x-for="activity in activities" :key="activity.id">
                        <a :href="activity.url"
                           class="group p-3 rounded-xl border border-border-line-1 bg-muted/40 hover:bg-muted hover:border-brand-400 hover:shadow-2xs transition flex items-start gap-3 text-left block cursor-pointer">
                            <!-- Icon Badge -->
                            <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 mt-0.5 shadow-2xs"
                                 :class="badgeIconBg(activity.badge_color)">
                                <template x-if="activity.icon === 'wallet'">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a2.25 2.25 0 00-2.25-2.25H15a3 3 0 11-6 0H5.25A2.25 2.25 0 003 12m18 0v6a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 9m18 0V6a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 6v3" />
                                    </svg>
                                </template>
                                <template x-if="activity.icon === 'heart'">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                                    </svg>
                                </template>
                                <template x-if="activity.icon === 'user'">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                    </svg>
                                </template>
                                <template x-if="activity.icon === 'calendar'">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                                    </svg>
                                </template>
                                <template x-if="activity.icon !== 'wallet' && activity.icon !== 'heart' && activity.icon !== 'user' && activity.icon !== 'calendar'">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V18a2.25 2.25 0 002.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5M6 7.5h3v3H6v-3z" />
                                    </svg>
                                </template>
                            </div>

                            <!-- Content Info -->
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-1.5">
                                    <span class="text-xs font-bold text-foreground group-hover:text-brand-700 transition truncate" x-text="activity.title"></span>
                                    <span class="text-[10px] text-muted-foreground shrink-0 font-medium" x-text="activity.time_ago"></span>
                                </div>
                                <p class="text-xs text-muted-foreground-1 mt-0.5 line-clamp-2 leading-relaxed" x-text="activity.desc"></p>
                                <div class="mt-1.5 flex items-center justify-between">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold"
                                          :class="badgePillBg(activity.badge_color)"
                                          x-text="activity.badge">
                                    </span>
                                    <span class="inline-flex items-center gap-1 text-[11px] font-bold text-brand-700 group-hover:text-brand-900 transition">
                                        <span>Buka</span>
                                        <svg class="w-3 h-3 group-hover:translate-x-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                        </svg>
                                    </span>
                                </div>
                            </div>
                        </a>
                    </template>
                    <template x-if="!activities || activities.length === 0">
                        <div class="py-8 text-center text-xs text-muted-foreground">
                            Belum ada aktivitas tercatat hari ini.
                        </div>
                    </template>
                </div>
            </div>

            <!-- Footer Card: Action Links -->
            <div class="pt-3 border-t border-border-line-1 flex items-center justify-between text-xs">
                <a href="{{ route('admin.kelola-donasi.index') }}" class="font-bold text-brand-700 hover:text-brand-900 transition flex items-center gap-1">
                    <span>Kelola Semua Donasi</span>
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </a>
                <a href="{{ route('admin.laporan-ekspor.index') }}" class="font-medium text-muted-foreground hover:text-foreground transition">
                    Rekap Laporan
                </a>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- BARIS 3: SEBARAN DONASI (DIPINDAH KE BAWAH)                               -->
    <!-- ========================================================================= -->
    <div class="pt-2">
        <div class="bg-card rounded-2xl p-4 sm:p-6 border border-border shadow-2xs flex flex-col justify-between"
             x-data="distributionDonutChart(@js($distribusiData))">
            <!-- Header Donut Card -->
            <div class="pb-3 border-b border-border-line-1 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="text-base sm:text-lg font-bold text-foreground tracking-tight">Sebaran Donasi</h2>
                        <span class="text-2xs font-semibold px-2 py-0.5 rounded-full bg-brand-50 text-brand-800 border border-brand-200">
                            Terverifikasi
                        </span>
                    </div>
                    <p class="text-xs text-muted-foreground-1 mt-0.5">Proporsi penyaluran berdasarkan program kampanye</p>
                </div>
                <div class="text-xs text-muted-foreground-1 flex items-center gap-2">
                    <span>Total Dana Binaan:</span>
                    <span class="font-extrabold text-foreground text-sm sm:text-base tabular"
                          x-text="'Rp' + new Intl.NumberFormat('id-ID').format(Math.round(Number(distData.total_nominal || 0)))">
                        Rp{{ number_format($distribusiData['total_nominal'], 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center pt-4">
                <!-- Donut Chart Canvas Container -->
                <div class="lg:col-span-5 py-2 flex items-center justify-center min-h-[250px] w-full">
                    <div x-ref="donutContainer" class="w-full flex items-center justify-center"></div>
                </div>

                <!-- Custom Informative Legend List -->
                <div class="lg:col-span-7 space-y-2.5">
                    <template x-for="(label, idx) in distData.labels" :key="idx">
                        <div class="flex items-center justify-between p-2.5 rounded-xl border border-border-line-1 bg-muted/40 hover:bg-muted transition text-xs">
                            <div class="flex items-center gap-2.5 min-w-0 pr-2">
                                <span class="w-3 h-3 rounded-full shrink-0" :style="'background-color: ' + distData.colors[idx]"></span>
                                <span class="font-semibold text-foreground truncate" x-text="label"></span>
                            </div>
                            <div class="flex items-center gap-2.5 shrink-0">
                                <span class="font-bold text-foreground tabular"
                                      x-text="'Rp' + (distData.series[idx] >= 1000000 ? (distData.series[idx] / 1000000).toFixed(1) + 'Jt' : new Intl.NumberFormat('id-ID').format(distData.series[idx]))">
                                </span>
                                <span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-card border border-border text-muted-foreground-2 tabular"
                                      x-text="distData.percentages[idx] + '%'">
                                </span>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script Grafik ApexCharts & Auto-refresh -->
<script>
    function donationTrendChart(initialData) {
        return {
            chartData: initialData,
            currentPeriod: '6m',
            chartInstance: null,
            get activeMetrics() {
                return this.chartData[this.currentPeriod] || {
                    label: '',
                    categories: [],
                    nominal: [],
                    donatur: [],
                    total_nominal: 0,
                    total_donatur: 0
                };
            },
            init() {
                this.$nextTick(() => {
                    const checkAndInit = () => {
                        if (typeof ApexCharts !== 'undefined' && this.$refs.chartContainer) {
                            this.renderChart();
                        } else {
                            setTimeout(checkAndInit, 50);
                        }
                    };
                    checkAndInit();
                });

                this._dashboardChartListener = (event) => {
                    const freshChartData = event?.detail?.chartData;
                    if (!freshChartData) return;
                    this.chartData = freshChartData;
                    const data = this.activeMetrics;
                    if (this.chartInstance) {
                        this.chartInstance.updateOptions({
                            xaxis: { categories: data.categories },
                            series: [
                                {
                                    name: 'Nominal Donasi (Rp)',
                                    type: 'area',
                                    data: (data.nominal || []).map(Number)
                                },
                                {
                                    name: 'Jumlah Donatur',
                                    type: 'column',
                                    data: (data.donatur || []).map(Number)
                                }
                            ]
                        }, false, true);
                    }
                };
                window.addEventListener('admin:realtime-dashboard', this._dashboardChartListener);
            },
            destroy() {
                if (this._dashboardChartListener) {
                    window.removeEventListener('admin:realtime-dashboard', this._dashboardChartListener);
                }
            },
            changePeriod(period) {
                this.currentPeriod = period;
                const data = this.activeMetrics;
                if (this.chartInstance) {
                    this.chartInstance.updateOptions({
                        xaxis: {
                            categories: data.categories
                        },
                        series: [
                            {
                                name: 'Nominal Donasi (Rp)',
                                type: 'area',
                                data: (data.nominal || []).map(Number)
                            },
                            {
                                name: 'Jumlah Donatur',
                                type: 'column',
                                data: (data.donatur || []).map(Number)
                            }
                        ]
                    }, true, true);
                }
            },
            renderChart() {
                if (!this.$refs.chartContainer || typeof ApexCharts === 'undefined') return;

                if (this.chartInstance) {
                    try { this.chartInstance.destroy(); } catch (e) {}
                }

                const data = this.activeMetrics;
                const options = {
                    series: [
                        {
                            name: 'Nominal Donasi (Rp)',
                            type: 'area',
                            data: (data.nominal || []).map(Number)
                        },
                        {
                            name: 'Jumlah Donatur',
                            type: 'column',
                            data: (data.donatur || []).map(Number)
                        }
                    ],
                    chart: {
                        height: 290,
                        type: 'line',
                        toolbar: { show: false },
                        fontFamily: 'inherit',
                        animations: {
                            enabled: true,
                            easing: 'easeinout',
                            speed: 500
                        }
                    },
                    stroke: {
                        curve: 'smooth',
                        width: [2.5, 0]
                    },
                    fill: {
                        type: ['gradient', 'solid'],
                        gradient: {
                            shadeIntensity: 1,
                            opacityFrom: 0.35,
                            opacityTo: 0.05,
                            stops: [0, 95, 100]
                        }
                    },
                    colors: ['#16a34a', '#94a3b8'],
                    plotOptions: {
                        bar: {
                            columnWidth: '22%',
                            borderRadius: 4
                        }
                    },
                    dataLabels: {
                        enabled: false
                    },
                    xaxis: {
                        categories: data.categories,
                        axisBorder: { show: false },
                        axisTicks: { show: false },
                        labels: {
                            style: {
                                colors: '#475569',
                                fontSize: '11px',
                                fontWeight: 600
                            }
                        }
                    },
                    yaxis: [
                        {
                            seriesName: 'Nominal Donasi (Rp)',
                            min: 0,
                            title: { text: undefined },
                            labels: {
                                style: {
                                    colors: '#475569',
                                    fontSize: '11px',
                                    fontWeight: 600
                                },
                                formatter: function (value) {
                                    const val = Number(value);
                                    if (val >= 1000000) {
                                        return (val / 1000000).toFixed(0) + ' Jt';
                                    } else if (val >= 1000) {
                                        return (val / 1000).toFixed(0) + ' Rb';
                                    }
                                    return val;
                                }
                            }
                        },
                        {
                            seriesName: 'Jumlah Donatur',
                            opposite: true,
                            min: 0,
                            title: { text: undefined },
                            labels: {
                                style: {
                                    colors: '#475569',
                                    fontSize: '11px',
                                    fontWeight: 600
                                },
                                formatter: function (value) {
                                    return Math.round(Number(value)) + ' org';
                                }
                            }
                        }
                    ],
                    grid: {
                        borderColor: '#f1f5f9',
                        strokeDashArray: 4,
                        padding: {
                            left: 10,
                            right: 10
                        }
                    },
                    legend: {
                        show: false
                    },
                    tooltip: {
                        shared: true,
                        intersect: false,
                        theme: 'light',
                        y: {
                            formatter: function (y, { seriesIndex }) {
                                if (seriesIndex === 0) {
                                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(y);
                                }
                                return y + ' Donatur';
                            }
                        }
                    }
                };

                this.chartInstance = new ApexCharts(this.$refs.chartContainer, options);
                this.chartInstance.render();
            }
        };
    }

    function distributionDonutChart(initialDistData) {
        return {
            distData: initialDistData,
            donutInstance: null,
            init() {
                this.$nextTick(() => {
                    const checkAndInit = () => {
                        if (typeof ApexCharts !== 'undefined' && this.$refs.donutContainer) {
                            this.renderChart();
                        } else {
                            setTimeout(checkAndInit, 50);
                        }
                    };
                    checkAndInit();
                });

                this._dashboardDonutListener = (event) => {
                    const freshDist = event?.detail?.distribusiData;
                    if (!freshDist) return;
                    this.distData = freshDist;
                    if (this.donutInstance) {
                        this.donutInstance.updateOptions({
                            labels: this.distData.labels || [],
                            colors: this.distData.colors || ['#16a34a', '#2563eb', '#ea580c', '#eab308', '#8b5cf6'],
                            series: (this.distData.series || []).map(Number)
                        }, false, true);
                    }
                };
                window.addEventListener('admin:realtime-dashboard', this._dashboardDonutListener);
            },
            destroy() {
                if (this._dashboardDonutListener) {
                    window.removeEventListener('admin:realtime-dashboard', this._dashboardDonutListener);
                }
            },
            renderChart() {
                if (!this.$refs.donutContainer || typeof ApexCharts === 'undefined') return;

                if (this.donutInstance) {
                    try { this.donutInstance.destroy(); } catch (e) {}
                }

                const options = {
                    series: (this.distData.series || []).map(Number),
                    labels: this.distData.labels || [],
                    colors: this.distData.colors || ['#16a34a', '#2563eb', '#ea580c', '#eab308', '#8b5cf6'],
                    chart: {
                        type: 'donut',
                        height: 250,
                        width: '100%',
                        fontFamily: 'inherit',
                        animations: {
                            enabled: true,
                            easing: 'easeinout',
                            speed: 500
                        }
                    },
                    stroke: {
                        width: 2,
                        colors: ['#ffffff']
                    },
                    plotOptions: {
                        pie: {
                            donut: {
                                size: '68%',
                                labels: {
                                    show: true,
                                    name: {
                                        show: true,
                                        fontSize: '12px',
                                        fontWeight: 600,
                                        color: '#475569',
                                        offsetY: -5
                                    },
                                    value: {
                                        show: true,
                                        fontSize: '15px',
                                        fontWeight: 800,
                                        color: '#0f172a',
                                        offsetY: 4,
                                        formatter: function (val) {
                                            const num = Number(val);
                                            if (num >= 1000000) {
                                                return 'Rp' + (num / 1000000).toFixed(1) + 'Jt';
                                            }
                                            return 'Rp' + new Intl.NumberFormat('id-ID').format(num);
                                        }
                                    },
                                    total: {
                                        show: true,
                                        label: 'Realisasi',
                                        fontSize: '11px',
                                        fontWeight: 600,
                                        color: '#64748b',
                                        formatter: (w) => {
                                            const total = w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                            if (total >= 1000000) {
                                                return 'Rp' + (total / 1000000).toFixed(1) + 'Jt';
                                            }
                                            return 'Rp' + new Intl.NumberFormat('id-ID').format(total);
                                        }
                                    }
                                }
                            }
                        }
                    },
                    dataLabels: {
                        enabled: false
                    },
                    legend: {
                        show: false
                    },
                    tooltip: {
                        theme: 'light',
                        y: {
                            formatter: function (val) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(val);
                            }
                        }
                    }
                };

                this.donutInstance = new ApexCharts(this.$refs.donutContainer, options);
                this.donutInstance.render();
            }
        };
    }
</script>
@endsection
