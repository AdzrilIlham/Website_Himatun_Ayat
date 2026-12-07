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

    public function deleted(Model $model): void
    {
        $this->bumpForModel($model);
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
