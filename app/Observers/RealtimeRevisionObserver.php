<?php

namespace App\Observers;

use App\Models\AnakAsuh;
use App\Models\BeritaKegiatan;
use App\Models\Donasi;
use App\Models\Kampanye;
use App\Models\PengajuanKegiatan;
use App\Models\PengeluaranOperasional;
use App\Models\PenyaluranDana;
use App\Services\RealtimeVersionService;
use Illuminate\Database\Eloquent\Model;

class RealtimeRevisionObserver
{
    public function __construct(
        protected RealtimeVersionService $versions
    ) {}

    public function saved(Model $model): void
    {
        $this->bumpForModel($model);
    }

    public function created(Model $model): void
    {
        $actorId = auth()->id();
        $actorId = is_numeric($actorId) ? (int) $actorId : null;

        if ($model instanceof Donasi && $model->status === 'pending') {
            $searchTarget = $model->kode_donasi ?: $model->nama_donatur;
            $this->versions->pushEvent([
                'key' => 'donasi-'.$model->id,
                'category' => 'donasi',
                'type' => 'info',
                'title' => 'Donasi Baru Masuk',
                'message' => 'Rp'.number_format((float) $model->nominal, 0, ',', '.').' dari '.$model->nama_donatur.' ('.$model->metode_pembayaran.')',
                'badge' => 'Perlu Verifikasi',
                'badge_color' => 'amber',
                'icon' => 'wallet',
                'url' => $this->safeRoute('admin.kelola-donasi.index', ['search' => $searchTarget]),
                'actor_id' => $actorId,
            ]);

            return;
        }

        if ($model instanceof PengajuanKegiatan && $model->status === 'menunggu') {
            $tanggalLabel = $model->tanggal ? ' ('.$model->tanggal->translatedFormat('d M Y').')' : '';
            $this->versions->pushEvent([
                'key' => 'pengajuan-'.$model->id,
                'category' => 'pengajuan',
                'type' => 'warning',
                'title' => 'Pengajuan Kegiatan Baru',
                'message' => $model->nama_pemohon.' — '.$model->jenis_kegiatan.$tanggalLabel,
                'badge' => 'Menunggu ACC',
                'badge_color' => 'blue',
                'icon' => 'calendar',
                'url' => $this->safeRoute('admin.pengajuan-kegiatan.index', ['status' => 'menunggu']),
                'actor_id' => $actorId,
            ]);
        }
    }

    public function updated(Model $model): void
    {
        if ($model instanceof Donasi && $model->wasChanged('bukti_transfer_path') && filled($model->bukti_transfer_path) && $model->status === 'pending') {
            $actorId = auth()->id();
            $actorId = is_numeric($actorId) ? (int) $actorId : null;
            $searchTarget = $model->kode_donasi ?: $model->nama_donatur;

            $this->versions->pushEvent([
                'key' => 'donasi-receipt-'.$model->id,
                'category' => 'bukti_transfer',
                'type' => 'success',
                'title' => 'Bukti Transfer Diunggah',
                'message' => $model->nama_donatur.' mengunggah bukti pembayaran Rp'.number_format((float) $model->nominal, 0, ',', '.'),
                'badge' => 'Siap Diverifikasi',
                'badge_color' => 'emerald',
                'icon' => 'receipt',
                'url' => $this->safeRoute('admin.kelola-donasi.index', ['search' => $searchTarget]),
                'actor_id' => $actorId,
            ]);
        }
    }

    public function deleted(Model $model): void
    {
        $this->bumpForModel($model);
    }

    /**
     * Resolve a named route safely without failing if route helpers are unavailable.
     *
     * @param  array<string, mixed>  $params
     */
    protected function safeRoute(string $name, array $params = []): string
    {
        try {
            return route($name, $params);
        } catch (\Throwable) {
            return '#';
        }
    }

    protected function bumpForModel(Model $model): void
    {
        if ($model instanceof Donasi || $model instanceof PenyaluranDana || $model instanceof PengeluaranOperasional) {
            $this->versions->bump('donasi');

            return;
        }

        if ($model instanceof PengajuanKegiatan) {
            $this->versions->bump('pengajuan');

            return;
        }

        if ($model instanceof Kampanye) {
            $this->versions->bump('kampanye');

            return;
        }

        if ($model instanceof BeritaKegiatan) {
            $this->versions->bump('berita');

            return;
        }

        if ($model instanceof AnakAsuh) {
            $this->versions->bump('anak_asuh');
        }
    }
}
