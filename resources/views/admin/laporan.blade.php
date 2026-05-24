@extends('layouts.app')

@section('title', 'Laporan')

@section('content')

@php

    use App\Models\Laporan;

    $laporans = Laporan::latest()->get();

    $totalProduksi = $laporans->sum('total_produksi');

    $avgDinas = $laporans->avg('persentase_dinas');

    $avgJual = $laporans->avg('persentase_jual');

@endphp

{{-- Heading --}}
<div class="d-sm-flex align-items-center justify-content-between mb-4">

    <h1 class="h3 mb-0 text-gray-800">
        Laporan Produksi Jagung
    </h1>

    <div>

    <a href="{{ route('admin.export-excel') }}"
    class="btn btn-success btn-sm shadow-sm">

    <i class="fas fa-file-excel fa-sm text-white-50"></i>
    Export Excel

</a>

<a href="{{ route('admin.export-pdf') }}"
    class="btn btn-danger btn-sm shadow-sm">

    <i class="fas fa-file-pdf fa-sm text-white-50"></i>
    Export PDF

</a>

    </div>

</div>

{{-- Filter --}}
<div class="card shadow mb-4">

    <div class="card-header py-3">

        <h6 class="m-0 font-weight-bold text-success">
            Filter Laporan
        </h6>

    </div>

    <div class="card-body">

        <form action="" method="GET">

            <div class="row">

                <div class="col-md-4">

                    <div class="form-group">

                        <label>
                            Periode
                        </label>

                        <input type="month"
                            name="periode"
                            class="form-control">

                    </div>

                </div>

                <div class="col-md-4 d-flex align-items-end">

                    <button type="submit"
                        class="btn btn-success">

                        <i class="fas fa-search"></i>
                        Tampilkan

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

{{-- Statistik --}}
<div class="row">

    {{-- Total Produksi --}}
    <div class="col-xl-4 col-md-6 mb-4">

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

    {{-- Persentase Dinas --}}
    <div class="col-xl-4 col-md-6 mb-4">

        <div class="card border-left-primary shadow h-100 py-2">

            <div class="card-body">

                <div class="row no-gutters align-items-center">

                    <div class="col mr-2">

                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Persentase di salurkan ke Dinas
                        </div>

                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ number_format($avgDinas, 1) }}%
                        </div>

                    </div>

                    <div class="col-auto">

                        <i class="fas fa-chart-pie fa-2x text-gray-300"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- Persentase Penjualan --}}
    <div class="col-xl-4 col-md-6 mb-4">

        <div class="card border-left-warning shadow h-100 py-2">

            <div class="card-body">

                <div class="row no-gutters align-items-center">

                    <div class="col mr-2">

                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Persentase di jual Sendiri
                        </div>

                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ number_format($avgJual, 1) }}%
                        </div>

                    </div>

                    <div class="col-auto">

                        <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

{{-- Table --}}
<div class="card shadow mb-4">

    <div class="card-header py-3">

        <h6 class="m-0 font-weight-bold text-success">
            Data Laporan Produksi
        </h6>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead class="bg-success text-white">

                    <tr>

                        <th width="60">No</th>
                        <th>Periode</th>
                        <th>Total Produksi</th>
                        <th>Persentase di Salurkan ke Dinas</th>
                        <th>Persentase di jual sendiri</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($laporans as $laporan)

                        <tr>

                            <td>
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                {{ $laporan->periode }}
                            </td>

                            <td>
                                {{ number_format($laporan->total_produksi) }} Kg
                            </td>

                            <td>
                                <span class="badge badge-primary p-2">
                                    {{ number_format($laporan->persentase_dinas, 1) }}%
                                </span>
                            </td>

                            <td>
                                <span class="badge badge-warning p-2">
                                    {{ number_format($laporan->persentase_jual, 1) }}%
                                </span>
                            </td>
                            
                        </tr>

                    @empty

                        <tr>

                            <td colspan="6" class="text-center">

                                Data laporan belum tersedia

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection