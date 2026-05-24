@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

@php

    use App\Models\User;
    use App\Models\Panen;

    // Total Petani
    $totalPetani = User::where('role', 'petani')->count();

    // Total Panen
    $totalPanen = Panen::sum('total_panen');

    // Total Disalurkan ke Dinas
    $totalDinas = Panen::sum('hasil_dinas');

    // Total Dijual
    $totalJual = Panen::sum('hasil_jual');

    // Persentase
    $persentaseDinas = 0;
    $persentaseJual = 0;

    if ($totalPanen > 0) {

        $persentaseDinas =
            ($totalDinas / $totalPanen) * 100;

        $persentaseJual =
            ($totalJual / $totalPanen) * 100;
    }

@endphp

{{-- Heading --}}
<div class="d-sm-flex align-items-center justify-content-between mb-4">

    <h1 class="h3 mb-0 text-gray-800">
        Dashboard
    </h1>

</div>

{{-- CARD --}}
<div class="row">

    {{-- Total Petani --}}
    <div class="col-xl-3 col-md-6 mb-4">

        <div class="card border-left-success shadow h-100 py-2">

            <div class="card-body">

                <div class="row no-gutters align-items-center">

                    <div class="col mr-2">

                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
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

    {{-- Total Panen --}}
    <div class="col-xl-3 col-md-6 mb-4">

        <div class="card border-left-primary shadow h-100 py-2">

            <div class="card-body">

                <div class="row no-gutters align-items-center">

                    <div class="col mr-2">

                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Panen
                        </div>

                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ number_format($totalPanen) }} Kg
                        </div>

                    </div>

                    <div class="col-auto">
                        <i class="fas fa-seedling fa-2x text-gray-300"></i>
                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- Total Dinas --}}
    <div class="col-xl-3 col-md-6 mb-4">

        <div class="card border-left-warning shadow h-100 py-2">

            <div class="card-body">

                <div class="row no-gutters align-items-center">

                    <div class="col mr-2">

                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Disalurkan ke Dinas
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

    {{-- Total Dijual --}}
    <div class="col-xl-3 col-md-6 mb-4">

        <div class="card border-left-danger shadow h-100 py-2">

            <div class="card-body">

                <div class="row no-gutters align-items-center">

                    <div class="col mr-2">

                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                            Dijual Sendiri
                        </div>

                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ number_format($totalJual) }} Kg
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

{{-- PERSENTASE --}}
<div class="row">

    {{-- Persentase Dinas --}}
    <div class="col-xl-6 col-md-6 mb-4">

        <div class="card border-left-info shadow h-100 py-2">

            <div class="card-body">

                <div class="row no-gutters align-items-center">

                    <div class="col mr-2">

                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Persentase Yang Di Salurkan Ke Dinas
                        </div>

                        <div class="h5 mb-2 font-weight-bold text-gray-800">
                            {{ number_format($persentaseDinas, 2) }}%
                        </div>

                        <div class="progress progress-sm mr-2">

                            <div class="progress-bar bg-info"
                                role="progressbar"
                                style="width: {{ $persentaseDinas }}%">

                            </div>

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
    <div class="col-xl-6 col-md-6 mb-4">

        <div class="card border-left-success shadow h-100 py-2">

            <div class="card-body">

                <div class="row no-gutters align-items-center">

                    <div class="col mr-2">

                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Persentase Dijual Sendiri
                        </div>

                        <div class="h5 mb-2 font-weight-bold text-gray-800">
                            {{ number_format($persentaseJual, 2) }}%
                        </div>

                        <div class="progress progress-sm mr-2">

                            <div class="progress-bar bg-success"
                                role="progressbar"
                                style="width: {{ $persentaseJual }}%">

                            </div>

                        </div>

                    </div>

                    <div class="col-auto">
                        <i class="fas fa-chart-bar fa-2x text-gray-300"></i>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection