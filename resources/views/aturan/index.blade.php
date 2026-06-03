@extends('layouts.app')

@section('title', 'Aturan Fuzzy')
@section('page_title', 'Aturan Fuzzy')
@section('page_subtitle', 'Daftar rule Fuzzy Mamdani berdasarkan variabel penjualan dan stok akhir.')

@section('content')
<div class="content-card">
    <div class="alert alert-info border-0">
        Sistem memakai operator <strong>MIN</strong> untuk evaluasi rule dan <strong>MAX</strong> untuk agregasi output.
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
            <tr>
                <th>Kode</th>
                <th>Penjualan</th>
                <th>Stok</th>
                <th>Hasil Restock</th>
                <th>Kondisi Rule</th>
            </tr>
            </thead>
            <tbody>
            @foreach($aturan as $rule)
                <tr>
                    <td><strong>{{ $rule->kode_rule }}</strong></td>
                    <td>{{ ucfirst($rule->penjualan) }}</td>
                    <td>{{ ucfirst($rule->stok) }}</td>
                    <td><span class="badge bg-primary">{{ ucfirst($rule->hasil_restock) }}</span></td>
                    <td>{{ $rule->kondisi_rule }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
