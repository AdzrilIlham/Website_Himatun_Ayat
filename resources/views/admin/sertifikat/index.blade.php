@extends('layouts.admin')

@section('title', 'Sertifikat & Legalitas - Admin Panel Himatun Ayat')
@section('breadcrumb', 'Sertifikat & Legalitas')

@section('content')
<div class="space-y-5 pb-12 w-full max-w-full min-w-0"
     x-data="{
        selectedSertifikat: null,
        createImagePreview: null,
        editImagePreview: null,
        editData: {
            id: '',
            judul: '',
            nomor: '',
            deskripsi: '',
            badge_text: 'Resmi Terverifikasi',
            badge_variant: 'success',
            icon: 'notary',
            footer_text: '',
            urutan: 0,
            is_active: '1',
            gambar_url: ''
        },
        openDetail(item) {
            this.selectedSertifikat = item;
        },
        openEdit(item) {
            this.editImagePreview = null;
            this.editData = {
                id: item.id,
                judul: item.judul || '',
                nomor: item.nomor || '',
                deskripsi: item.deskripsi || '',
                badge_text: item.badge_text || 'Resmi Terverifikasi',
                badge_variant: item.badge_variant || 'success',
                icon: item.icon || 'notary',
                footer_text: item.footer_text || '',
                urutan: item.urutan ?? 0,
                is_active: item.is_active ? '1' : '0',
                gambar_url: item.gambar_url || ''
            };
            this.$nextTick(() => {
                const form = this.$root.querySelector('#edit-sertifikat-form');
                ['badge_variant', 'icon', 'is_active'].forEach((name) => {
                    const select = form?.querySelector('[name=' + name + ']');
                    if (select && typeof window.syncPrelineSelect === 'function') {
                        window.syncPrelineSelect(select);
                    }
                });
            });
        },
        handleCreateImage(e) {
            const file = e.target.files[0];
            this.createImagePreview = file ? URL.createObjectURL(file) : null;
        },
        clearCreateImage() {
            this.createImagePreview = null;
            const input = document.getElementById('create_sertifikat_input');
            if (input) input.value = '';
        },
        handleEditImage(e) {
            const file = e.target.files[0];
            this.editImagePreview = file ? URL.createObjectURL(file) : null;
        },
        clearEditImage() {
            this.editImagePreview = null;
            const input = document.getElementById('edit_sertifikat_input');
            if (input) input.value = '';
        }
     }">

    @if($errors->any())
        <div class="p-3.5 rounded-xl bg-danger-soft border border-danger/30 text-danger text-xs sm:text-sm">
            <p class="font-bold mb-1">Terjadi kesalahan pada input data:</p>
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-brand-900">Sertifikat &amp; Legalitas</h1>
            <p class="text-xs text-muted-foreground-1 mt-0.5">Kelola dokumen resmi dan sertifikat lembaga yang tampil pada halaman Tentang Kami.</p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('tentang-kami') }}#legalitas"
               target="_blank"
               rel="noopener noreferrer"
               class="btn btn-secondary rounded-xl px-3.5 py-2.5 text-xs font-semibold inline-flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                </svg>
                <span>Lihat Halaman Publik</span>
            </a>
            <button type="button"
                    data-hs-overlay="#create-sertifikat-modal"
                    class="btn btn-primary rounded-xl px-4 py-2.5 text-xs font-semibold shadow-sm hover:shadow-md active:scale-[0.98] transition-all duration-150 inline-flex items-center gap-1.5 cursor-pointer">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Tambah Sertifikat</span>
            </button>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
        <div class="bg-card border border-border rounded-2xl p-4 shadow-2xs flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-muted-foreground-1">Total Sertifikat</p>
                <p class="text-2xl font-bold text-foreground mt-1 tabular-nums">{{ $stats['total'] }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-brand-50 text-brand-700 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                </svg>
            </div>
        </div>
        <div class="bg-card border border-border rounded-2xl p-4 shadow-2xs flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-muted-foreground-1">Status Aktif</p>
                <p class="text-2xl font-bold text-brand-700 mt-1 tabular-nums">{{ $stats['aktif'] }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-brand-100 text-brand-800 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </div>
        </div>
        <div class="bg-card border border-border rounded-2xl p-4 shadow-2xs flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-muted-foreground-1">Status Draft</p>
                <p class="text-2xl font-bold text-amber-700 mt-1 tabular-nums">{{ $stats['nonaktif'] }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m6.75 12H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                </svg>
            </div>
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="bg-card border border-border rounded-2xl p-4 shadow-2xs">
        <form method="GET" action="{{ route('admin.sertifikat.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <svg class="w-4 h-4 text-muted-foreground absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Cari judul sertifikat, nomor dokumen, atau badge..."
                       class="w-full rounded-xl border border-border bg-card pl-10 pr-4 py-2 text-xs sm:text-sm text-foreground placeholder:text-muted-foreground focus:border-brand-700 focus:outline-hidden">
            </div>
            <div class="w-full sm:w-48">
                <x-preline-select name="status"
                                  placeholder="Semua Status"
                                  toggle-classes="hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-2 ps-3.5 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-layer border border-border rounded-xl text-start text-xs sm:text-sm text-foreground focus:outline-hidden focus:border-brand-700">
                    <option value="">Semua Status</option>
                    <option value="aktif" @selected($status === 'aktif')>Aktif</option>
                    <option value="draft" @selected(in_array($status, ['draft', 'nonaktif'], true))>Draft</option>
                </x-preline-select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="btn btn-primary rounded-xl px-4 py-2 text-xs font-semibold cursor-pointer">Filter</button>
                @if($search || $status)
                    <a href="{{ route('admin.sertifikat.index') }}" class="btn btn-secondary rounded-xl px-3.5 py-2 text-xs font-semibold">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table Card -->
    <div class="bg-card border border-border rounded-2xl shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-border bg-muted/60 text-[11px] font-bold uppercase tracking-wider text-muted-foreground-1">
                        <th class="px-4 py-3.5 w-16 text-center">Urutan</th>
                        <th class="px-4 py-3.5 w-24">Pratinjau</th>
                        <th class="px-4 py-3.5">Judul &amp; Nomor Dokumen</th>
                        <th class="px-4 py-3.5">Badge &amp; Ikon</th>
                        <th class="px-4 py-3.5 text-center">Status</th>
                        <th class="px-4 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border text-xs sm:text-sm">
                    @forelse($sertifikatList as $item)
                        <tr class="hover:bg-muted/30 transition-colors">
                            <td class="px-4 py-3.5 text-center font-bold text-muted-foreground-2 tabular-nums">
                                {{ $item->urutan }}
                            </td>
                            <td class="px-4 py-3.5">
                                @if($item->gambar_url)
                                    <button type="button"
                                            @click='openDetail(@json($item))'
                                            data-hs-overlay="#detail-sertifikat-modal"
                                            class="block w-20 h-12 rounded-lg overflow-hidden border border-border bg-muted hover:opacity-90 transition cursor-pointer">
                                        <img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}" class="w-full h-full object-cover object-top">
                                    </button>
                                @else
                                    <div class="w-20 h-12 rounded-lg border border-dashed border-border bg-muted/50 flex items-center justify-center text-[10px] text-muted-foreground">
                                        Tanpa Gambar
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 max-w-md">
                                <p class="font-bold text-foreground line-clamp-2">{{ $item->judul }}</p>
                                @if($item->nomor)
                                    <p class="text-xs text-brand-800 font-semibold mt-0.5 tabular-nums">{{ $item->nomor }}</p>
                                @endif
                                @if($item->footer_text)
                                    <p class="text-[11px] text-muted-foreground-1 mt-1 line-clamp-1">{{ $item->footer_text }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $item->badge_variant === 'success' ? 'bg-brand-700 text-white' : 'bg-brand-100 border border-brand-200 text-brand-900' }}">
                                    {{ $item->badge_text }}
                                </span>
                                <p class="text-[11px] text-muted-foreground-1 mt-1">
                                    Ikon: {{ $iconOptions[$item->icon] ?? $item->icon }}
                                </p>
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                @if($item->is_active)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-brand-100 text-brand-800">
                                        <span class="w-1.5 h-1.5 rounded-full bg-brand-600"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        Draft
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button"
                                            @click='openDetail(@json($item))'
                                            data-hs-overlay="#detail-sertifikat-modal"
                                            title="Lihat Pratinjau"
                                            class="p-2 rounded-lg border border-border bg-surface text-foreground hover:bg-surface-hover transition cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        </svg>
                                    </button>
                                    <button type="button"
                                            @click='openEdit(@json($item))'
                                            data-hs-overlay="#edit-sertifikat-modal"
                                            title="Edit Sertifikat"
                                            class="p-2 rounded-lg border border-border bg-surface text-brand-700 hover:bg-brand-50 transition cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125" />
                                        </svg>
                                    </button>
                                    <form method="POST" action="{{ route('admin.sertifikat.destroy', $item) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                data-confirm="Hapus sertifikat '{{ $item->judul }}' secara permanen?"
                                                data-confirm-title="Konfirmasi Hapus Sertifikat"
                                                data-confirm-type="danger"
                                                data-confirm-button="Ya, Hapus"
                                                title="Hapus Sertifikat"
                                                class="p-2 rounded-lg border border-border bg-surface text-danger hover:bg-danger-soft transition cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center">
                                <p class="text-sm font-semibold text-foreground">Belum ada data sertifikat.</p>
                                <p class="text-xs text-muted-foreground-1 mt-1">Klik tombol "Tambah Sertifikat" untuk mengunggah dokumen legalitas atau sertifikat resmi yayasan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($sertifikatList->hasPages())
            <div class="px-4 py-3 border-t border-border">
                {{ $sertifikatList->links() }}
            </div>
        @endif
    </div>

    <!-- ================= MODAL TAMBAH SERTIFIKAT ================= -->
    <div id="create-sertifikat-modal"
         class="hs-overlay hidden size-full fixed top-0 inset-s-0 z-[100] overflow-x-hidden overflow-y-auto pointer-events-none"
         role="dialog"
         tabindex="-1"
         aria-labelledby="create-sertifikat-modal-label">
        <div class="hs-overlay-open:opacity-100 hs-overlay-open:duration-300 opacity-0 ease-out transition-all sm:max-w-xl sm:w-full m-3 sm:mx-auto min-h-[calc(100%-3.5rem)] flex items-center justify-center">
            <div class="relative bg-overlay rounded-2xl shadow-2xl border border-overlay-line overflow-hidden w-full flex flex-col max-h-[90vh] pointer-events-auto">
                <div class="px-5 py-4 border-b border-border-line-1 flex items-center justify-between bg-muted">
                    <h3 id="create-sertifikat-modal-label" class="font-bold text-base text-foreground">Tambah Sertifikat / Legalitas</h3>
                    <button type="button"
                            data-hs-overlay="#create-sertifikat-modal"
                            class="size-8 inline-flex justify-center items-center rounded-full bg-surface border border-surface-line text-surface-foreground hover:bg-surface-hover transition cursor-pointer"
                            aria-label="Tutup">
                        <svg class="shrink-0 size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form method="POST"
                      action="{{ route('admin.sertifikat.store') }}"
                      data-image-authorization="{{ route('admin.image-uploads.store') }}"
                      class="overflow-y-auto p-5 space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-semibold text-muted-foreground-2 mb-1">Judul Sertifikat / Dokumen <span class="text-danger">*</span></label>
                        <input type="text" name="judul" required placeholder="Contoh: Keputusan Menteri Hukum dan HAM RI tentang Pengesahan Badan Hukum Yayasan" class="w-full rounded-xl border border-border px-3.5 py-2 text-sm focus:border-primary focus:outline-hidden">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-muted-foreground-2 mb-1">Nomor Dokumen / Sertifikat</label>
                            <input type="text" name="nomor" placeholder="Contoh: Nomor: AHU-0012596.AH.01.04.Tahun 2022" class="w-full rounded-xl border border-border px-3.5 py-2 text-sm focus:border-primary focus:outline-hidden">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-foreground-2 mb-1">Teks Badge Status <span class="text-danger">*</span></label>
                            <input type="text" name="badge_text" required value="Resmi Terverifikasi" placeholder="Contoh: Kemenkumham RI Sah" class="w-full rounded-xl border border-border px-3.5 py-2 text-sm focus:border-primary focus:outline-hidden">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-muted-foreground-2 mb-1">Gaya Badge</label>
                            <x-preline-select name="badge_variant" toggle-classes="hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-2 ps-3.5 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-layer border border-border rounded-xl text-start text-sm text-foreground focus:outline-hidden focus:border-primary">
                                @foreach($badgeVariants as $val => $label)
                                    <option value="{{ $val }}" @selected($val === 'success')>{{ $label }}</option>
                                @endforeach
                            </x-preline-select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-foreground-2 mb-1">Ikon Kartu</label>
                            <x-preline-select name="icon" toggle-classes="hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-2 ps-3.5 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-layer border border-border rounded-xl text-start text-sm text-foreground focus:outline-hidden focus:border-primary">
                                @foreach($iconOptions as $val => $label)
                                    <option value="{{ $val }}" @selected($val === 'notary')>{{ $label }}</option>
                                @endforeach
                            </x-preline-select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-foreground-2 mb-1">Urutan Tampil</label>
                            <input type="number" name="urutan" min="0" value="0" class="w-full rounded-xl border border-border px-3.5 py-2 text-sm focus:border-primary focus:outline-hidden">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-muted-foreground-2 mb-1">Deskripsi Singkat</label>
                        <textarea name="deskripsi" rows="3" placeholder="Penjelasan singkat isi atau dasar hukum sertifikat..." class="w-full rounded-xl border border-border px-3.5 py-2 text-sm focus:border-primary focus:outline-hidden"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-muted-foreground-2 mb-1">Keterangan Footer</label>
                        <input type="text" name="footer_text" placeholder="Contoh: Ditetapkan di Jakarta, 14 Juni 2022 • Daftar Yayasan No. ..." class="w-full rounded-xl border border-border px-3.5 py-2 text-sm focus:border-primary focus:outline-hidden">
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="block text-xs font-semibold text-muted-foreground-2">Gambar / Scan Sertifikat</label>
                            <span class="text-[11px] text-muted-foreground">Maks. 5MB (JPG, PNG, WebP)</span>
                        </div>
                        <div class="space-y-2.5">
                            <template x-if="createImagePreview">
                                <div class="relative rounded-xl overflow-hidden border border-border bg-muted aspect-[16/7]">
                                    <img :src="createImagePreview" alt="Preview Sertifikat" class="w-full h-full object-cover object-top">
                                    <button type="button"
                                            @click="clearCreateImage"
                                            title="Hapus gambar"
                                            class="absolute top-2 right-2 bg-danger text-white rounded-full w-6 h-6 flex items-center justify-center text-xs shadow-sm cursor-pointer">&times;</button>
                                </div>
                            </template>
                            <input type="file"
                                   id="create_sertifikat_input"
                                   data-image-field="sertifikat"
                                   accept="image/jpeg,image/png,image/webp"
                                   @change="handleCreateImage"
                                   class="w-full text-xs text-muted-foreground-1 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100 cursor-pointer">
                            <p data-image-upload-status role="status" class="text-xs text-brand-700 font-medium"></p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-muted-foreground-2 mb-1">Status Publikasi</label>
                        <x-preline-select name="is_active" toggle-classes="hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-2 ps-3.5 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-layer border border-border rounded-xl text-start text-sm text-foreground focus:outline-hidden focus:border-primary">
                            <option value="1" selected>Aktif (Tampilkan di Halaman Tentang Kami)</option>
                            <option value="0">Draft (Simpan tanpa ditampilkan ke publik)</option>
                        </x-preline-select>
                    </div>

                    <div class="pt-3 border-t border-border-line-1 flex items-center justify-end gap-2">
                        <button type="button" data-hs-overlay="#create-sertifikat-modal" class="btn btn-secondary rounded-xl px-4 py-2 text-xs font-semibold cursor-pointer">Batal</button>
                        <button type="submit"
                                data-confirm="Simpan data sertifikat / dokumen legalitas baru ke sistem?"
                                data-confirm-title="Konfirmasi Simpan Data"
                                data-confirm-type="success"
                                data-confirm-button="Ya, Simpan"
                                class="btn btn-primary rounded-xl px-4 py-2 text-xs font-semibold shadow-sm cursor-pointer">Simpan Sertifikat</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ================= MODAL EDIT SERTIFIKAT ================= -->
    <div id="edit-sertifikat-modal"
         class="hs-overlay hidden size-full fixed top-0 inset-s-0 z-[100] overflow-x-hidden overflow-y-auto pointer-events-none"
         role="dialog"
         tabindex="-1"
         aria-labelledby="edit-sertifikat-modal-label">
        <div class="hs-overlay-open:opacity-100 hs-overlay-open:duration-300 opacity-0 ease-out transition-all sm:max-w-xl sm:w-full m-3 sm:mx-auto min-h-[calc(100%-3.5rem)] flex items-center justify-center">
            <div class="relative bg-overlay rounded-2xl shadow-2xl border border-overlay-line overflow-hidden w-full flex flex-col max-h-[90vh] pointer-events-auto">
                <div class="px-5 py-4 border-b border-border-line-1 flex items-center justify-between bg-muted">
                    <h3 id="edit-sertifikat-modal-label" class="font-bold text-base text-foreground">Edit Sertifikat / Legalitas</h3>
                    <button type="button"
                            data-hs-overlay="#edit-sertifikat-modal"
                            class="size-8 inline-flex justify-center items-center rounded-full bg-surface border border-surface-line text-surface-foreground hover:bg-surface-hover transition cursor-pointer"
                            aria-label="Tutup">
                        <svg class="shrink-0 size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form id="edit-sertifikat-form"
                      method="POST"
                      :action="'{{ route('admin.sertifikat.index') }}/' + editData.id"
                      data-image-authorization="{{ route('admin.image-uploads.store') }}"
                      :data-image-record="editData.id"
                      class="overflow-y-auto p-5 space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-xs font-semibold text-muted-foreground-2 mb-1">Judul Sertifikat / Dokumen <span class="text-danger">*</span></label>
                        <input type="text" name="judul" x-model="editData.judul" required class="w-full rounded-xl border border-border px-3.5 py-2 text-sm focus:border-primary focus:outline-hidden">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-muted-foreground-2 mb-1">Nomor Dokumen / Sertifikat</label>
                            <input type="text" name="nomor" x-model="editData.nomor" class="w-full rounded-xl border border-border px-3.5 py-2 text-sm focus:border-primary focus:outline-hidden">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-foreground-2 mb-1">Teks Badge Status <span class="text-danger">*</span></label>
                            <input type="text" name="badge_text" x-model="editData.badge_text" required class="w-full rounded-xl border border-border px-3.5 py-2 text-sm focus:border-primary focus:outline-hidden">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-muted-foreground-2 mb-1">Gaya Badge</label>
                            <x-preline-select name="badge_variant" x-model="editData.badge_variant" toggle-classes="hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-2 ps-3.5 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-layer border border-border rounded-xl text-start text-sm text-foreground focus:outline-hidden focus:border-primary">
                                @foreach($badgeVariants as $val => $label)
                                    <option value="{{ $val }}">{{ $label }}</option>
                                @endforeach
                            </x-preline-select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-foreground-2 mb-1">Ikon Kartu</label>
                            <x-preline-select name="icon" x-model="editData.icon" toggle-classes="hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-2 ps-3.5 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-layer border border-border rounded-xl text-start text-sm text-foreground focus:outline-hidden focus:border-primary">
                                @foreach($iconOptions as $val => $label)
                                    <option value="{{ $val }}">{{ $label }}</option>
                                @endforeach
                            </x-preline-select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-foreground-2 mb-1">Urutan Tampil</label>
                            <input type="number" name="urutan" min="0" x-model="editData.urutan" class="w-full rounded-xl border border-border px-3.5 py-2 text-sm focus:border-primary focus:outline-hidden">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-muted-foreground-2 mb-1">Deskripsi Singkat</label>
                        <textarea name="deskripsi" rows="3" x-model="editData.deskripsi" class="w-full rounded-xl border border-border px-3.5 py-2 text-sm focus:border-primary focus:outline-hidden"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-muted-foreground-2 mb-1">Keterangan Footer</label>
                        <input type="text" name="footer_text" x-model="editData.footer_text" class="w-full rounded-xl border border-border px-3.5 py-2 text-sm focus:border-primary focus:outline-hidden">
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="block text-xs font-semibold text-muted-foreground-2">Ganti Gambar Sertifikat (Opsional)</label>
                            <span class="text-[11px] text-muted-foreground">Maks. 5MB (JPG, PNG, WebP)</span>
                        </div>
                        <div class="space-y-2.5">
                            <template x-if="editImagePreview || editData.gambar_url">
                                <div class="relative rounded-xl overflow-hidden border border-border bg-muted aspect-[16/7]">
                                    <img :src="editImagePreview || editData.gambar_url" alt="Preview Sertifikat" class="w-full h-full object-cover object-top">
                                    <button type="button"
                                            x-show="editImagePreview"
                                            @click="clearEditImage"
                                            title="Batalkan gambar baru"
                                            class="absolute top-2 right-2 bg-danger text-white rounded-full w-6 h-6 flex items-center justify-center text-xs shadow-sm cursor-pointer">&times;</button>
                                </div>
                            </template>
                            <input type="file"
                                   id="edit_sertifikat_input"
                                   data-image-field="sertifikat"
                                   accept="image/jpeg,image/png,image/webp"
                                   @change="handleEditImage"
                                   class="w-full text-xs text-muted-foreground-1 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100 cursor-pointer">
                            <p data-image-upload-status role="status" class="text-xs text-brand-700 font-medium"></p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-muted-foreground-2 mb-1">Status Publikasi</label>
                        <x-preline-select name="is_active" x-model="editData.is_active" toggle-classes="hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-2 ps-3.5 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-layer border border-border rounded-xl text-start text-sm text-foreground focus:outline-hidden focus:border-primary">
                            <option value="1">Aktif (Tampilkan di Halaman Tentang Kami)</option>
                            <option value="0">Draft (Simpan tanpa ditampilkan ke publik)</option>
                        </x-preline-select>
                    </div>

                    <div class="pt-3 border-t border-border-line-1 flex items-center justify-end gap-2">
                        <button type="button" data-hs-overlay="#edit-sertifikat-modal" class="btn btn-secondary rounded-xl px-4 py-2 text-xs font-semibold cursor-pointer">Batal</button>
                        <button type="submit"
                                data-confirm="Simpan perubahan data sertifikat ini?"
                                data-confirm-title="Konfirmasi Perubahan Data"
                                data-confirm-type="success"
                                data-confirm-button="Ya, Simpan"
                                class="btn btn-primary rounded-xl px-4 py-2 text-xs font-semibold shadow-sm cursor-pointer">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ================= MODAL DETAIL / PRATINJAU SERTIFIKAT ================= -->
    <div id="detail-sertifikat-modal"
         class="hs-overlay hidden size-full fixed top-0 inset-s-0 z-[100] overflow-x-hidden overflow-y-auto pointer-events-none"
         role="dialog"
         tabindex="-1"
         aria-labelledby="detail-sertifikat-modal-label">
        <div class="hs-overlay-open:opacity-100 hs-overlay-open:duration-300 opacity-0 ease-out transition-all sm:max-w-2xl sm:w-full m-3 sm:mx-auto min-h-[calc(100%-3.5rem)] flex items-center justify-center">
            <div class="relative bg-overlay rounded-2xl shadow-2xl border border-overlay-line overflow-hidden w-full flex flex-col max-h-[90vh] pointer-events-auto">
                <div class="px-5 py-4 border-b border-border-line-1 flex items-center justify-between bg-muted">
                    <div>
                        <h3 id="detail-sertifikat-modal-label" class="font-bold text-base text-foreground" x-text="selectedSertifikat ? selectedSertifikat.judul : 'Pratinjau Sertifikat'"></h3>
                        <p class="text-xs text-muted-foreground-1 mt-0.5" x-text="selectedSertifikat && selectedSertifikat.nomor ? selectedSertifikat.nomor : ''"></p>
                    </div>
                    <button type="button"
                            data-hs-overlay="#detail-sertifikat-modal"
                            class="size-8 inline-flex justify-center items-center rounded-full bg-surface border border-surface-line text-surface-foreground hover:bg-surface-hover transition cursor-pointer"
                            aria-label="Tutup">
                        <svg class="shrink-0 size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="p-5 overflow-y-auto space-y-4" x-show="selectedSertifikat">
                    <template x-if="selectedSertifikat && selectedSertifikat.gambar_url">
                        <div class="rounded-xl overflow-hidden border border-border bg-muted/40 flex items-center justify-center p-2">
                            <img :src="selectedSertifikat.gambar_url" :alt="selectedSertifikat.judul" class="max-h-[60vh] w-auto max-w-full rounded-lg object-contain">
                        </div>
                    </template>
                    <p class="text-xs sm:text-sm text-muted-foreground-2 leading-relaxed" x-text="selectedSertifikat && selectedSertifikat.deskripsi ? selectedSertifikat.deskripsi : 'Tidak ada deskripsi tambahan.'"></p>
                    <p class="text-xs text-muted-foreground-1 border-t border-border pt-3" x-show="selectedSertifikat && selectedSertifikat.footer_text" x-text="selectedSertifikat ? selectedSertifikat.footer_text : ''"></p>
                </div>
                <div class="px-5 py-3 border-t border-border-line-1 flex justify-end bg-overlay">
                    <button type="button" data-hs-overlay="#detail-sertifikat-modal" class="btn btn-secondary rounded-xl px-4 py-2 text-xs font-semibold cursor-pointer">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
