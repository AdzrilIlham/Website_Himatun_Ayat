@extends('layouts.admin')

@section('content')
<div class="space-y-5 pb-12"
     x-data="adminPengajuanPage({{ Js::from($agendaTerjadwal ?? []) }})"
     :data-realtime-modal-open="(detailModalOpen || editModalOpen || tolakModalOpen || setujuiModalOpen || hapusModalOpen) ? 'true' : 'false'">
    <!-- Top Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-brand-900">Pengajuan Jadwal & Kunjungan</h1>
            <p class="text-xs text-muted-foreground-1 mt-0.5">Kelola verifikasi permohonan kunjungan dan agenda kegiatan dari masyarakat/komunitas.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('berita-kegiatan.index') }}#kalender-kegiatan" target="_blank"
               class="btn btn-secondary rounded-xl px-3.5 py-2 text-xs font-semibold shadow-2xs hover:border-brand-200 hover:bg-brand-50/50 active:scale-[0.98] transition-all duration-150 cursor-pointer">
                <svg class="w-4 h-4 text-brand-700 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                </svg>
                <span>Lihat Kalender Publik</span>
            </a>
        </div>
    </div>

    <div data-admin-filter-scope="pengajuan-kegiatan" class="space-y-4">
    <!-- 4 Summary Stat Cards -->
    <div data-admin-filter-sync="stat-cards" class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4">
        <!-- Semua -->
        <a href="{{ route('admin.pengajuan-kegiatan.index', ['status' => 'semua']) }}"
           data-admin-filter-link
           class="bg-card rounded-2xl p-4 border transition {{ $status === 'semua' ? 'border-brand-700 ring-2 ring-brand-700/20' : 'border-border hover:border-brand-300' }}">
            <p class="text-2xs font-bold uppercase tracking-wider text-muted-foreground-1">Total Pengajuan</p>
            <p class="text-2xl sm:text-3xl font-extrabold text-foreground tabular mt-1">{{ $counts['total'] }}</p>
        </a>

        <!-- Menunggu -->
        <a href="{{ route('admin.pengajuan-kegiatan.index', ['status' => 'menunggu']) }}"
           data-admin-filter-link
           class="bg-card rounded-2xl p-4 border transition {{ $status === 'menunggu' ? 'border-warning ring-2 ring-warning/20' : 'border-border hover:border-warning' }}">
            <div class="flex items-center justify-between">
                <p class="text-2xs font-bold uppercase tracking-wider text-warning">Menunggu Konfirmasi</p>
                <span class="size-2 rounded-full bg-warning animate-pulse"></span>
            </div>
            <p class="text-2xl sm:text-3xl font-extrabold text-warning tabular mt-1">{{ $counts['menunggu'] }}</p>
        </a>

        <!-- Disetujui (ACC) -->
        <a href="{{ route('admin.pengajuan-kegiatan.index', ['status' => 'disetujui']) }}"
           data-admin-filter-link
           class="bg-card rounded-2xl p-4 border transition {{ $status === 'disetujui' ? 'border-success ring-2 ring-success/20' : 'border-border hover:border-success' }}">
            <p class="text-2xs font-bold uppercase tracking-wider text-brand-700">Disetujui / Terbit</p>
            <p class="text-2xl sm:text-3xl font-extrabold text-brand-700 tabular mt-1">{{ $counts['disetujui'] }}</p>
        </a>

        <!-- Ditolak -->
        <a href="{{ route('admin.pengajuan-kegiatan.index', ['status' => 'ditolak']) }}"
           data-admin-filter-link
           class="bg-card rounded-2xl p-4 border transition {{ $status === 'ditolak' ? 'border-danger ring-2 ring-danger/20' : 'border-border hover:border-danger' }}">
            <p class="text-2xs font-bold uppercase tracking-wider text-danger">Ditolak</p>
            <p class="text-2xl sm:text-3xl font-extrabold text-danger tabular mt-1">{{ $counts['ditolak'] }}</p>
        </a>
    </div>

    <!-- Filter & Search Form -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-card p-3 rounded-2xl border border-border">
        <div data-sliding-pills data-admin-filter-sync="status-pills" class="relative inline-flex flex-wrap items-center p-1 rounded-xl bg-muted/60 border border-border max-w-full gap-1">
            <span data-sliding-pill-bg aria-hidden="true" class="absolute top-0 left-0 rounded-xl bg-brand-700 shadow-xs transition-[transform,width,height] duration-250 ease-out pointer-events-none z-0"></span>
            <a href="{{ route('admin.pengajuan-kegiatan.index', ['status' => 'semua', 'search' => $search]) }}"
               data-admin-filter-link
               data-pill-active="{{ $status === 'semua' ? 'true' : 'false' }}"
               class="relative z-10 px-3.5 py-1.5 rounded-xl text-xs font-semibold transition-colors duration-200 whitespace-nowrap {{ $status === 'semua' ? 'text-white' : 'text-muted-foreground-2 hover:text-brand-600 hover:bg-brand-50/70' }}">
                Semua
            </a>
            <a href="{{ route('admin.pengajuan-kegiatan.index', ['status' => 'menunggu', 'search' => $search]) }}"
               data-admin-filter-link
               data-pill-active="{{ $status === 'menunggu' ? 'true' : 'false' }}"
               class="relative z-10 px-3.5 py-1.5 rounded-xl text-xs font-semibold transition-colors duration-200 whitespace-nowrap {{ $status === 'menunggu' ? 'text-white' : 'text-muted-foreground-2 hover:text-brand-600 hover:bg-brand-50/70' }}">
                Menunggu ({{ $counts['menunggu'] }})
            </a>
            <a href="{{ route('admin.pengajuan-kegiatan.index', ['status' => 'disetujui', 'search' => $search]) }}"
               data-admin-filter-link
               data-pill-active="{{ $status === 'disetujui' ? 'true' : 'false' }}"
               class="relative z-10 px-3.5 py-1.5 rounded-xl text-xs font-semibold transition-colors duration-200 whitespace-nowrap {{ $status === 'disetujui' ? 'text-white' : 'text-muted-foreground-2 hover:text-brand-600 hover:bg-brand-50/70' }}">
                Disetujui ({{ $counts['disetujui'] }})
            </a>
            <a href="{{ route('admin.pengajuan-kegiatan.index', ['status' => 'ditolak', 'search' => $search]) }}"
               data-admin-filter-link
               data-pill-active="{{ $status === 'ditolak' ? 'true' : 'false' }}"
               class="relative z-10 px-3.5 py-1.5 rounded-xl text-xs font-semibold transition-colors duration-200 whitespace-nowrap {{ $status === 'ditolak' ? 'text-white' : 'text-muted-foreground-2 hover:text-brand-600 hover:bg-brand-50/70' }}">
                Ditolak ({{ $counts['ditolak'] }})
            </a>
        </div>

        <form method="GET" action="{{ route('admin.pengajuan-kegiatan.index') }}" data-admin-filter-form data-admin-filter-sync="search-form" class="relative sm:w-64">
            <input type="hidden" name="status" value="{{ $status }}">
            <svg class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
            </svg>
            <input type="search" name="search" value="{{ $search }}" placeholder="Cari pemohon / acara..."
                   class="w-full rounded-xl border border-border bg-layer py-1.5 pl-9 pr-3 text-xs text-foreground placeholder:text-muted-foreground focus:border-brand-700 focus:outline-none">
        </form>
    </div>

    <div data-admin-filter-results>
    <!-- Data Table -->
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-muted text-muted-foreground-1 uppercase tracking-wider text-[11px] border-b border-border">
                    <tr>
                        <th class="py-3 px-4">Waktu Pengajuan</th>
                        <th class="py-3 px-4">Pemohon / Komunitas</th>
                        <th class="py-3 px-4">Jenis Kegiatan</th>
                        <th class="py-3 px-4">Jadwal Acara</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse($daftarPengajuan as $item)
                        <tr class="hover:bg-muted/40 transition">
                            <td class="py-3 px-4 whitespace-nowrap">
                                <p class="font-bold text-foreground">{{ $item->created_at->translatedFormat('d M Y') }}</p>
                                <p class="text-[11px] text-muted-foreground-1 font-mono">Pukul {{ $item->created_at->format('H:i') }} WIB</p>
                                <p class="text-[10px] text-brand-700 font-medium mt-0.5">{{ $item->created_at->diffForHumans() }}</p>
                            </td>
                            <td class="py-3 px-4">
                                <p class="font-bold text-foreground text-sm">{{ $item->nama_pemohon }}</p>
                                <div class="flex items-center gap-2 mt-0.5">
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $item->nomor_whatsapp) }}" target="_blank"
                                       class="inline-flex items-center gap-1 text-[11px] font-semibold text-brand-700 hover:underline">
                                        <span>WA: {{ $item->nomor_whatsapp }}</span>
                                    </a>
                                </div>
                            </td>
                            <td class="py-3 px-4 font-semibold text-brand-900">
                                {{ $item->jenis_kegiatan }}
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                <p class="font-bold text-foreground">{{ $item->tanggal->translatedFormat('d F Y') }}</p>
                                <p class="text-[11px] text-muted-foreground-1">{{ $item->waktu }}</p>
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                @php
                                    $infoBentrok = $bentrokMap[$item->id] ?? null;
                                    $sudahAdaJadwal = $infoBentrok !== null && $item->status === 'menunggu';
                                @endphp
                                @if($item->status === 'menunggu')
                                    @if($sudahAdaJadwal)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-2xs font-semibold bg-danger-soft text-danger"
                                              title="Bentrok / kurang dari jeda 1 jam dengan: {{ $infoBentrok['judul'] }} ({{ $infoBentrok['waktu'] }})">
                                            Bentrok Jam (&lt; 1 Jam Jeda)
                                        </span>
                                        <p class="mt-1 text-[10px] text-danger font-medium max-w-44 truncate"
                                           title="{{ $infoBentrok['judul'] }} ({{ $infoBentrok['waktu'] }})">
                                            Bentrok: {{ $infoBentrok['waktu'] }}
                                        </p>
                                    @else
                                        <span class="badge badge-warning">Menunggu</span>
                                    @endif
                                @elseif($item->status === 'disetujui')
                                    <span class="badge badge-success">Disetujui (ACC)</span>
                                @else
                                    <span class="badge badge-danger">Ditolak</span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex items-center justify-center gap-1.5">
                                    <!-- Tombol Detail -->
                                    <button type="button"
                                            @click="openDetail({
                                                ...{{ Js::from($item) }},
                                                waktu_diajukan_lengkap: 'Diajukan pada {{ $item->created_at->translatedFormat('d F Y, H:i') }} WIB ({{ $item->created_at->diffForHumans() }})'
                                            })"
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-border/80 bg-layer text-muted-foreground-2 hover:text-brand-700 hover:border-brand-200 hover:bg-brand-50 active:scale-95 transition-all duration-150 cursor-pointer"
                                            title="Lihat Rincian">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0Z" />
                                        </svg>
                                    </button>

                                    <!-- Tombol Edit -->
                                    <button type="button"
                                            @click="openEdit({{ Js::from($item) }})"
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-border/80 bg-layer text-muted-foreground-2 hover:text-brand-700 hover:border-brand-200 hover:bg-brand-50 active:scale-95 transition-all duration-150 cursor-pointer"
                                            title="Edit Data Pengajuan">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                        </svg>
                                    </button>

                                    @if($item->status === 'menunggu')
                                        @if($sudahAdaJadwal)
                                            <!-- Tombol ACC Disabled karena jam bentrok / jeda < 1 jam -->
                                            <button type="button"
                                                    disabled
                                                    class="btn btn-secondary rounded-lg px-2.5 h-8 text-2xs opacity-50 cursor-not-allowed"
                                                    title="Tidak bisa di-ACC karena jam bentrok atau jeda kurang dari 1 jam dengan: {{ $infoBentrok['judul'] }} ({{ $infoBentrok['waktu'] }})">
                                                <span>Bentrok</span>
                                            </button>
                                        @else
                                            <!-- Tombol Setujui (ACC) -->
                                            <button type="button"
                                                    @click="openSetujui({
                                                        ...{{ Js::from($item) }},
                                                        tanggal_label: '{{ $item->tanggal->translatedFormat('d F Y') }}'
                                                    })"
                                                    class="btn btn-primary rounded-lg px-2.5 h-8 text-2xs font-semibold shadow-2xs active:scale-95 transition-all duration-150 cursor-pointer"
                                                    title="Setujui dan Terbitkan ke Kalender">
                                                <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                                </svg>
                                                <span>ACC</span>
                                            </button>
                                        @endif

                                        <!-- Tombol Tolak -->
                                        <button type="button"
                                                @click="openTolak({
                                                    ...{{ Js::from($item) }},
                                                    tanggal_label: '{{ $item->tanggal->translatedFormat('d F Y') }}'
                                                })"
                                                class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-danger/30 bg-danger-soft/70 text-danger hover:bg-danger hover:text-white active:scale-95 transition-all duration-150 cursor-pointer"
                                                title="Tolak Pengajuan">
                                            <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    @endif

                                    <!-- Tombol Hapus (Delete) -->
                                    <button type="button"
                                            @click="openHapus({
                                                ...{{ Js::from($item) }},
                                                tanggal_label: '{{ $item->tanggal->translatedFormat('d F Y') }}'
                                            })"
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-border/80 bg-layer text-muted-foreground-2 hover:text-danger hover:border-danger/30 hover:bg-danger-soft active:scale-95 transition-all duration-150 cursor-pointer"
                                            title="Hapus Pengajuan">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-muted-foreground-1">
                                Belum ada data pengajuan kegiatan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($daftarPengajuan->hasPages())
            <div class="p-4 border-t border-border">
                {{ $daftarPengajuan->links() }}
            </div>
        @endif
    </div>
    </div>
    </div>

    <!-- MODAL DETAIL PENGAJUAN -->
    <div x-show="detailModalOpen" x-cloak
         class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs"
         @click.self="detailModalOpen = false">
        <div class="relative w-full max-w-lg rounded-3xl bg-card border border-border p-6 sm:p-7 shadow-2xl space-y-4">
            <div class="flex items-start justify-between">
                <div>
                    <span class="badge"
                          :class="selected.status === 'disetujui' ? 'badge-success' : (selected.status === 'ditolak' ? 'badge-danger' : 'badge-warning')"
                          x-text="selected.status ? selected.status.toUpperCase() : ''"></span>
                    <h3 class="mt-2 text-xl font-extrabold text-foreground" x-text="selected.nama_pemohon"></h3>
                    <p class="text-xs text-muted-foreground-1" x-text="selected.waktu_diajukan_lengkap || ('Diajukan pada ' + selected.created_at)"></p>
                </div>
                <button type="button"
                        @click="detailModalOpen = false"
                        aria-label="Tutup"
                        class="size-8 inline-flex items-center justify-center rounded-full bg-surface border border-surface-line text-surface-foreground hover:bg-surface-hover transition cursor-pointer shrink-0">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="p-4 rounded-2xl bg-muted/70 space-y-3 text-xs">
                <div class="flex justify-between border-b border-border/60 pb-2">
                    <span class="text-muted-foreground-1">Jenis Kegiatan</span>
                    <span class="font-bold text-foreground" x-text="selected.jenis_kegiatan"></span>
                </div>
                <div class="flex justify-between border-b border-border/60 pb-2">
                    <span class="text-muted-foreground-1">Jadwal Tanggal</span>
                    <span class="font-bold text-foreground" x-text="selected.tanggal"></span>
                </div>
                <div class="flex justify-between border-b border-border/60 pb-2">
                    <span class="text-muted-foreground-1">Waktu Pelaksanaan</span>
                    <span class="font-bold text-foreground" x-text="selected.waktu"></span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-muted-foreground-1">Nomor WhatsApp</span>
                    <a :href="'https://wa.me/' + (selected.nomor_whatsapp ? selected.nomor_whatsapp.replace(/[^0-9]/g, '') : '')"
                       target="_blank"
                       class="font-bold text-brand-700 hover:underline inline-flex items-center gap-1">
                        <span x-text="selected.nomor_whatsapp"></span>
                        <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                        </svg>
                    </a>
                </div>
            </div>

            <div>
                <p class="text-xs font-bold text-foreground mb-1">Rencana Kegiatan & Kebutuhan Fasilitas:</p>
                <p class="p-3.5 rounded-xl border border-border bg-layer text-xs leading-relaxed text-muted-foreground-2"
                   x-text="selected.rencana_kegiatan"></p>
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" @click="detailModalOpen = false" class="btn btn-secondary rounded-xl px-4 py-2 text-xs font-semibold active:scale-[0.98] transition-all duration-150 cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL TOLAK PENGAJUAN -->
    <div x-show="tolakModalOpen" x-cloak
         class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs"
         @click.self="tolakModalOpen = false"
         @keydown.escape.window="tolakModalOpen = false">
        <div class="relative w-full max-w-md rounded-3xl bg-card border border-border p-6 sm:p-7 shadow-2xl space-y-5">
            <div class="flex items-start gap-3.5">
                <div class="flex size-11 shrink-0 items-center justify-center rounded-2xl bg-danger-soft text-danger">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <h3 class="text-lg font-extrabold text-foreground leading-snug">Tolak Pengajuan Kegiatan?</h3>
                    <p class="mt-1 text-xs leading-relaxed text-muted-foreground-1">
                        Pengajuan dari <strong class="text-foreground" x-text="selected.nama_pemohon"></strong> akan ditolak dan slot jadwal tersebut akan terbuka kembali di kalender publik.
                    </p>
                </div>
            </div>

            <div class="rounded-2xl border border-danger/20 bg-danger-soft/40 p-4 space-y-2 text-xs">
                <div class="flex justify-between gap-3">
                    <span class="text-muted-foreground-1">Pemohon</span>
                    <span class="font-bold text-foreground text-right" x-text="selected.nama_pemohon"></span>
                </div>
                <div class="flex justify-between gap-3">
                    <span class="text-muted-foreground-1">Kegiatan</span>
                    <span class="font-bold text-foreground text-right" x-text="selected.jenis_kegiatan"></span>
                </div>
                <div class="flex justify-between gap-3">
                    <span class="text-muted-foreground-1">Jadwal</span>
                    <span class="font-bold text-foreground text-right" x-text="(selected.tanggal_label || selected.tanggal) + ' (' + selected.waktu + ')'"></span>
                </div>
            </div>

            <form :action="'{{ route('admin.pengajuan-kegiatan.index') }}/' + selected.id + '/tolak'" method="POST" class="flex items-center justify-end gap-2.5 pt-1">
                @csrf
                <button type="button" @click="tolakModalOpen = false" class="btn btn-secondary rounded-xl px-4 py-2 text-xs font-semibold active:scale-[0.98] transition-all duration-150 cursor-pointer">Batal</button>
                <button type="submit" class="btn btn-danger rounded-xl px-4 py-2 text-xs font-semibold shadow-sm hover:shadow-md active:scale-[0.98] transition-all duration-150 cursor-pointer">Ya, Tolak Pengajuan</button>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT DATA PENGAJUAN -->
    <div x-show="editModalOpen" x-cloak
         class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs"
         @click.self="editModalOpen = false">
        <div class="relative w-full max-w-lg rounded-3xl bg-card border border-border p-6 sm:p-7 shadow-2xl space-y-4 max-h-[92vh] overflow-y-auto">
            <div class="flex items-start justify-between border-b border-border pb-3">
                <div>
                    <h3 class="text-lg font-extrabold text-foreground">Edit Data Pengajuan Kegiatan</h3>
                    <p class="text-xs text-muted-foreground-1">Perbarui rincian waktu (08.00 – 19.00 WIB, wajib jeda 1 jam), pemohon, atau jadwal acara.</p>
                </div>
                <button type="button"
                        @click="editModalOpen = false"
                        aria-label="Tutup"
                        class="size-8 inline-flex items-center justify-center rounded-full bg-surface border border-surface-line text-surface-foreground hover:bg-surface-hover transition cursor-pointer shrink-0">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Info agenda lain di tanggal terpilih --}}
            <template x-if="eventsOnEditDate.length > 0">
                <div class="rounded-2xl border border-brand-200 bg-brand-50/80 p-3.5 text-xs">
                    <p class="font-extrabold text-brand-900">Agenda Terjadwal Lain di Tanggal Ini (Wajib Jeda Minimal 1 Jam):</p>
                    <ul class="mt-1.5 space-y-1 text-brand-800">
                        <template x-for="(ev, idx) in eventsOnEditDate" :key="'admin-ev-' + (ev.id || idx)">
                            <li class="flex items-center gap-2">
                                <span class="size-1.5 rounded-full bg-brand-700 shrink-0"></span>
                                <span class="font-bold" x-text="ev.time"></span>
                                <span class="text-muted-foreground-1">—</span>
                                <span class="truncate font-medium" x-text="ev.title"></span>
                            </li>
                        </template>
                    </ul>
                </div>
            </template>

            <form :action="'{{ route('admin.pengajuan-kegiatan.index') }}/' + selected.id" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="form-label text-xs">Nama Pemohon / Komunitas <span class="text-danger">*</span></label>
                    <input type="text" name="nama_pemohon" x-model="selected.nama_pemohon" required class="form-input text-xs">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="form-label text-xs">Nomor WhatsApp <span class="text-danger">*</span></label>
                        <input type="text" name="nomor_whatsapp" x-model="selected.nomor_whatsapp" required class="form-input text-xs">
                    </div>
                    <div>
                        <label class="form-label text-xs">Tanggal Pelaksanaan <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal" x-model="selected.tanggal" @change="onEditTanggalChange()" required class="form-input text-xs">
                    </div>
                </div>

                {{-- Waktu Mulai & Waktu Selesai (Dropdown 08.00 - 19.00 WIB per 1 Jam) --}}
                <input type="hidden" name="waktu" :value="selected.waktu">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="form-label text-xs">Waktu Mulai <span class="text-danger">*</span></label>
                        <select x-model="editWaktuMulai" @change="onEditWaktuMulaiChange()" required class="form-input text-xs cursor-pointer">
                            <option value="">Pilih jam mulai...</option>
                            <template x-for="jam in editWaktuMulaiOptions" :key="'edit-mulai-' + jam">
                                <option :value="jam" x-text="jam + ' WIB'"></option>
                            </template>
                        </select>
                    </div>
                    <div>
                        <label class="form-label text-xs">Waktu Selesai <span class="text-danger">*</span></label>
                        <select x-model="editWaktuSelesai" @change="onEditWaktuSelesaiChange()" :disabled="!editWaktuMulai" required class="form-input text-xs cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                            <option value="" x-text="editWaktuMulai ? 'Pilih jam selesai...' : 'Pilih jam mulai dahulu...'"></option>
                            <template x-for="jam in editWaktuSelesaiOptions" :key="'edit-selesai-' + jam">
                                <option :value="jam" x-text="jam + ' WIB'"></option>
                            </template>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="form-label text-xs">Jenis Kegiatan <span class="text-danger">*</span></label>
                    <select name="jenis_kegiatan" x-model="selected.jenis_kegiatan" required class="form-input text-xs">
                        <option value="Santunan & Bakti Sosial">Santunan & Bakti Sosial</option>
                        <option value="Buka Puasa Bersama (Bukber)">Buka Puasa Bersama (Bukber)</option>
                        <option value="Kunjungan / Silaturahmi Komunitas">Kunjungan / Silaturahmi Komunitas</option>
                        <option value="Edukasi / Pelatihan / Workshop">Edukasi / Pelatihan / Workshop</option>
                        <option value="Peringatan Hari Besar Islam (PHBI)">Peringatan Hari Besar Islam (PHBI)</option>
                        <option value="Perlombaan / Fun Games">Perlombaan / Fun Games</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                <div>
                    <label class="form-label text-xs">Rencana Kegiatan & Kebutuhan Fasilitas <span class="text-danger">*</span></label>
                    <textarea name="rencana_kegiatan" rows="3" x-model="selected.rencana_kegiatan" required class="form-input text-xs"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-border">
                    <button type="button" @click="editModalOpen = false" class="btn btn-secondary rounded-xl px-4 py-2 text-xs font-semibold active:scale-[0.98] transition-all duration-150 cursor-pointer">Batal</button>
                    <button type="submit"
                            data-confirm="Simpan perubahan data pengajuan kegiatan ini?"
                            data-confirm-title="Konfirmasi Perubahan Data"
                            data-confirm-type="success"
                            data-confirm-button="Ya, Simpan"
                            :disabled="!editWaktuMulai || !editWaktuSelesai"
                            class="btn btn-primary rounded-xl px-4 py-2 text-xs font-semibold shadow-sm hover:shadow-md active:scale-[0.98] transition-all duration-150 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL KONFIRMASI SETUJUI (ACC) -->
    <div x-show="setujuiModalOpen" x-cloak
         class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs"
         @click.self="setujuiModalOpen = false"
         @keydown.escape.window="setujuiModalOpen = false">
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
                    <span class="font-bold text-foreground text-right" x-text="selected.nama_pemohon"></span>
                </div>
                <div class="flex justify-between gap-3">
                    <span class="text-muted-foreground-1">Kegiatan</span>
                    <span class="font-bold text-brand-900 text-right" x-text="selected.jenis_kegiatan"></span>
                </div>
                <div class="flex justify-between gap-3">
                    <span class="text-muted-foreground-1">Jadwal</span>
                    <span class="font-bold text-foreground text-right" x-text="(selected.tanggal_label || selected.tanggal) + ' (' + selected.waktu + ')'"></span>
                </div>
            </div>

            <form :action="'{{ route('admin.pengajuan-kegiatan.index') }}/' + selected.id + '/setujui'" method="POST" class="flex items-center justify-end gap-2.5 pt-1">
                @csrf
                <button type="button" @click="setujuiModalOpen = false" class="btn btn-secondary rounded-xl px-4 py-2 text-xs font-semibold active:scale-[0.98] transition-all duration-150 cursor-pointer">Batal</button>
                <button type="submit" class="btn btn-primary rounded-xl px-4 py-2 text-xs font-semibold shadow-sm hover:shadow-md active:scale-[0.98] transition-all duration-150 cursor-pointer">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                    <span>Ya, Setujui (ACC)</span>
                </button>
            </form>
        </div>
    </div>

    <!-- MODAL KONFIRMASI HAPUS PENGAJUAN -->
    <div x-show="hapusModalOpen" x-cloak
         class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs"
         @click.self="hapusModalOpen = false"
         @keydown.escape.window="hapusModalOpen = false">
        <div class="relative w-full max-w-md rounded-3xl bg-card border border-border p-6 sm:p-7 shadow-2xl space-y-5">
            <div class="flex items-start gap-3.5">
                <div class="flex size-11 shrink-0 items-center justify-center rounded-2xl bg-danger-soft text-danger">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <h3 class="text-lg font-extrabold text-foreground leading-snug">Hapus Pengajuan Permanen?</h3>
                    <p class="mt-1 text-xs leading-relaxed text-muted-foreground-1">
                        Data pengajuan dari <strong class="text-foreground" x-text="selected.nama_pemohon"></strong> akan dihapus permanen. Jika sudah terbit di kalender, agenda publiknya juga ikut terhapus.
                    </p>
                </div>
            </div>

            <form :action="'{{ route('admin.pengajuan-kegiatan.index') }}/' + selected.id" method="POST" class="flex items-center justify-end gap-2.5 pt-1">
                @csrf
                @method('DELETE')
                <button type="button" @click="hapusModalOpen = false" class="btn btn-secondary rounded-xl px-4 py-2 text-xs font-semibold active:scale-[0.98] transition-all duration-150 cursor-pointer">Batal</button>
                <button type="submit" class="btn btn-danger rounded-xl px-4 py-2 text-xs font-semibold shadow-sm hover:shadow-md active:scale-[0.98] transition-all duration-150 cursor-pointer">Ya, Hapus Permanen</button>
            </form>
        </div>
    </div>
</div>

<script>
    function adminPengajuanPage(scheduledEvents) {
        return {
            detailModalOpen: false,
            tolakModalOpen: false,
            editModalOpen: false,
            setujuiModalOpen: false,
            hapusModalOpen: false,
            selected: {},
            scheduledEvents: Array.isArray(scheduledEvents) ? scheduledEvents : [],
            jamOptions: [
                '08.00', '09.00', '10.00', '11.00', '12.00', '13.00',
                '14.00', '15.00', '16.00', '17.00', '18.00', '19.00'
            ],
            editWaktuMulai: '',
            editWaktuSelesai: '',

            parseTimeRange(timeStr) {
                if (!timeStr || typeof timeStr !== 'string') {
                    return null;
                }
                const match = timeStr.match(/(\d{1,2})[.:](\d{2})\s*[-–—]\s*(\d{1,2})[.:](\d{2})/);
                if (!match) {
                    return null;
                }
                const startH = parseInt(match[1], 10) + (parseInt(match[2], 10) / 60);
                const endH = parseInt(match[3], 10) + (parseInt(match[4], 10) / 60);
                return { start: startH, end: endH };
            },

            get eventsOnEditDate() {
                if (!this.selected || !this.selected.tanggal) {
                    return [];
                }
                const excludeId = this.selected.berita_kegiatan_id ? Number(this.selected.berita_kegiatan_id) : 0;
                return this.scheduledEvents.filter(
                    (ev) => ev.date_iso === this.selected.tanggal && Number(ev.id) !== excludeId
                );
            },

            isEditTimeValid(startHour, endHour) {
                if (isNaN(startHour) || isNaN(endHour) || endHour <= startHour) {
                    return false;
                }
                const existing = this.eventsOnEditDate;
                for (let i = 0; i < existing.length; i++) {
                    const range = this.parseTimeRange(existing[i].time);
                    if (!range) continue;
                    const finishesBefore = endHour <= (range.start - 1);
                    const startsAfter = startHour >= (range.end + 1);
                    if (!finishesBefore && !startsAfter) {
                        return false;
                    }
                }
                return true;
            },

            get editWaktuMulaiOptions() {
                return this.jamOptions.slice(0, -1).filter((jam) => {
                    const h = parseInt(jam, 10);
                    return this.isEditTimeValid(h, h + 1);
                });
            },

            get editWaktuSelesaiOptions() {
                if (!this.editWaktuMulai) {
                    return [];
                }
                const mulaiH = parseInt(this.editWaktuMulai, 10);
                return this.jamOptions.filter((jam) => {
                    const selesaiH = parseInt(jam, 10);
                    return selesaiH > mulaiH && this.isEditTimeValid(mulaiH, selesaiH);
                });
            },

            syncSelectedWaktu() {
                if (this.editWaktuMulai && this.editWaktuSelesai) {
                    this.selected.waktu = this.editWaktuMulai + ' - ' + this.editWaktuSelesai + ' WIB';
                } else {
                    this.selected.waktu = '';
                }
            },

            onEditTanggalChange() {
                if (this.editWaktuMulai) {
                    const mulaiH = parseInt(this.editWaktuMulai, 10);
                    if (!this.isEditTimeValid(mulaiH, mulaiH + 1)) {
                        this.editWaktuMulai = '';
                        this.editWaktuSelesai = '';
                    } else if (this.editWaktuSelesai) {
                        const selesaiH = parseInt(this.editWaktuSelesai, 10);
                        if (!this.isEditTimeValid(mulaiH, selesaiH)) {
                            this.editWaktuSelesai = '';
                        }
                    }
                }
                this.syncSelectedWaktu();
            },

            onEditWaktuMulaiChange() {
                if (this.editWaktuSelesai) {
                    const mulaiH = parseInt(this.editWaktuMulai, 10);
                    const selesaiH = parseInt(this.editWaktuSelesai, 10);
                    if (!this.editWaktuMulai || selesaiH <= mulaiH || !this.isEditTimeValid(mulaiH, selesaiH)) {
                        this.editWaktuSelesai = '';
                    }
                }
                this.syncSelectedWaktu();
            },

            onEditWaktuSelesaiChange() {
                this.syncSelectedWaktu();
            },

            openDetail(item) {
                this.selected = item;
                this.detailModalOpen = true;
            },

            openEdit(item) {
                this.selected = { ...item };
                if (this.selected.tanggal && this.selected.tanggal.includes('T')) {
                    this.selected.tanggal = this.selected.tanggal.split('T')[0];
                }

                // Ekstrak jam mulai & selesai dari string waktu sebelumnya (dibulatkan ke jam 08.00 - 19.00)
                const parsed = this.parseTimeRange(this.selected.waktu || '');
                if (parsed) {
                    const startInt = Math.min(18, Math.max(8, Math.floor(parsed.start)));
                    const endInt = Math.min(19, Math.max(startInt + 1, Math.ceil(parsed.end)));
                    const startStr = String(startInt).padStart(2, '0') + '.00';
                    const endStr = String(endInt).padStart(2, '0') + '.00';

                    this.editWaktuMulai = this.isEditTimeValid(startInt, startInt + 1) ? startStr : '';
                    this.editWaktuSelesai = (this.editWaktuMulai && this.isEditTimeValid(startInt, endInt)) ? endStr : '';
                } else {
                    this.editWaktuMulai = '';
                    this.editWaktuSelesai = '';
                }

                this.syncSelectedWaktu();
                this.editModalOpen = true;
            },

            openTolak(item) {
                this.selected = item;
                this.tolakModalOpen = true;
            },

            openSetujui(item) {
                this.selected = item;
                this.setujuiModalOpen = true;
            },

            openHapus(item) {
                this.selected = item;
                this.hapusModalOpen = true;
            }
        };
    }
</script>
@endsection

