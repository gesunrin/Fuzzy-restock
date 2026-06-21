<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\RiwayatPrediksi;
use App\Models\StokPeriode;
use Illuminate\Database\Eloquent\Builder;

abstract class Controller
{
    protected function currentUser()
    {
        return auth()->user();
    }

    protected function isAdmin(): bool
    {
        return $this->currentUser()?->role === 'admin';
    }

    protected function currentTokoId(): ?int
    {
        return $this->currentUser()?->toko_id;
    }

    protected function filterBarangByToko(Builder $query): Builder
    {
        if ($this->isAdmin()) {
            return $query;
        }

        return $query->where('toko_id', $this->currentTokoId());
    }

    protected function filterStokByToko(Builder $query): Builder
    {
        if ($this->isAdmin()) {
            return $query;
        }

        return $query->whereHas('barang', function (Builder $barang) {
            $barang->where('toko_id', $this->currentTokoId());
        });
    }

    protected function filterRiwayatByToko(Builder $query): Builder
    {
        if ($this->isAdmin()) {
            return $query;
        }

        return $query->whereHas('barang', function (Builder $barang) {
            $barang->where('toko_id', $this->currentTokoId());
        });
    }

    protected function ensureBarangAllowed(Barang $barang): void
    {
        abort_unless($this->isAdmin() || (int) $barang->toko_id === (int) $this->currentTokoId(), 403);
    }

    protected function ensureStokAllowed(StokPeriode $stok): void
    {
        $stok->loadMissing('barang');
        abort_unless($this->isAdmin() || (int) $stok->barang?->toko_id === (int) $this->currentTokoId(), 403);
    }

    protected function ensureRiwayatAllowed(RiwayatPrediksi $riwayat): void
    {
        $riwayat->loadMissing('barang');
        abort_unless($this->isAdmin() || (int) $riwayat->barang?->toko_id === (int) $this->currentTokoId(), 403);
    }
}
