{{-- resources/views/dinas/monitoring.blade.php --}}

@extends('layouts.app')

@section('title', 'Monitoring Produksi')

@section('content')

@php

    use App\Models\Panen;
    use App\Models\User;

    $panens = Panen::with('user')->latest()->get();

    $totalProduksi = Panen::sum('total_panen');

    $totalPetani = User::where('role', 'petani')->count();

    $totalDinas = Panen::sum('hasil_dinas');

    $persentaseDinas = $totalProduksi > 0
        ? ($totalDinas / $totalProduksi) * 100
        : 0;

@endphp

{{-- Heading --}}
<div class="d-sm-flex align-items-center justify-content-between mb-4">

    <h1 class="h3 mb-0 text-gray-800">
        Monitoring Produksi Jagung
    </h1>

</div>

{{-- Statistik --}}
<div class="row">

    {{-- Total Produksi --}}
    <div class="col-xl-3 col-md-6 mb-4">

        <div class="card border-left-success shadow h-100 py-2">

            <div class="card-body">

                <div class="row no-gutters align-items-center">

                    <div class="col mr-2">

                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Total Produksi
                        </div>

                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ number_format($totalProduksi) }} Kg
                        </div>

                    </div>

                    <div class="col-auto">
                        <i class="fas fa-seedling fa-2x text-gray-300"></i>
                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- Total Petani --}}
    <div class="col-xl-3 col-md-6 mb-4">

        <div class="card border-left-primary shadow h-100 py-2">

            <div class="card-body">

                <div class="row no-gutters align-items-center">

                    <div class="col mr-2">

                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Petani
                        </div>

                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $totalPetani }}
                        </div>

                    </div>

                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- Persentase Dinas --}}
    <div class="col-xl-3 col-md-6 mb-4">

        <div class="card border-left-warning shadow h-100 py-2">

            <div class="card-body">

                <div class="row no-gutters align-items-center">

                    <div class="col mr-2">

                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Persentase Dinas
                        </div>

                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ number_format($persentaseDinas, 1) }}%
                        </div>

                    </div>

                    <div class="col-auto">
                        <i class="fas fa-chart-pie fa-2x text-gray-300"></i>
                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- Total Penyaluran --}}
    <div class="col-xl-3 col-md-6 mb-4">

        <div class="card border-left-danger shadow h-100 py-2">

            <div class="card-body">

                <div class="row no-gutters align-items-center">

                    <div class="col mr-2">

                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                            Penyaluran
                        </div>

                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ number_format($totalDinas) }} Kg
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

{{-- Table Monitoring --}}
<div class="card shadow mb-4">

    <div class="card-header py-3">

        <h6 class="m-0 font-weight-bold text-success">
            Monitoring Hasil Produksi Petani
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
                        <th>Hasil Dinas</th>
                        <th>Hasil Jual</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($panens as $panen)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $panen->user->nama ?? '-' }}</td>

                            <td>
                                {{ \Carbon\Carbon::parse($panen->tanggal_panen)->format('d M Y') }}
                            </td>

                            <td>
                                {{ number_format($panen->total_panen) }} Kg
                            </td>

                            <td>
                                {{ number_format($panen->hasil_dinas) }} Kg
                            </td>

                            <td>
                                {{ number_format($panen->hasil_jual) }} Kg
                            </td>

                            
                        </tr>

                    @empty

                        <tr>

                            <td colspan="7" class="text-center">
                                Data monitoring belum tersedia
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection