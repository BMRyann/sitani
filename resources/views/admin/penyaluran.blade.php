@extends('layouts.app')

@section('title', 'Penyaluran')

@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">

    <h1 class="h3 text-gray-800">
        Data Penyaluran Dinas
    </h1>

</div>

@php

    $totalPenyaluran = \App\Models\Panen::sum('hasil_dinas');

    $penyaluran = \App\Models\Panen::with('user')
                    ->where('hasil_dinas', '>', 0)
                    ->latest()
                    ->get();

@endphp

{{-- CARD TOTAL --}}
<div class="row">

    <div class="col-xl-4 col-md-6 mb-4">

        <div class="card border-left-success shadow h-100 py-2">

            <div class="card-body">

                <div class="row no-gutters align-items-center">

                    <div class="col mr-2">

                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Total Penyaluran ke Dinas
                        </div>

                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ number_format($totalPenyaluran) }} Kg
                        </div>

                    </div>

                    <div class="col-auto">
                        <i class="fas fa-truck fa-2x text-gray-300"></i>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

{{-- TABEL --}}
<div class="card shadow mb-4">

    <div class="card-header py-3">

        <h6 class="m-0 font-weight-bold text-success">
            Riwayat Penyaluran Dinas
        </h6>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead class="bg-success text-white">

                    <tr>
                        <th>No</th>
                        <th>Nama Petani</th>
                        <th>Tanggal Panen</th>
                        <th>Total Panen</th>
                        <th>Hasil Untuk Dinas</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($penyaluran as $item)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $item->user->nama ?? '-' }}</td>

                            <td>
                                {{ \Carbon\Carbon::parse($item->tanggal_panen)->format('d M Y') }}
                            </td>

                            <td>{{ number_format($item->total_panen) }} Kg</td>

                            <td>{{ number_format($item->hasil_dinas) }} Kg</td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5" class="text-center">
                                Data penyaluran belum tersedia
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection