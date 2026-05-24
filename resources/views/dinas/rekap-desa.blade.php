{{-- resources/views/dinas/rekap-desa.blade.php --}}

@extends('layouts.app')

@section('title', 'Rekap Per Desa')

@section('content')

<div class="card-header py-3 d-flex justify-content-between align-items-center">

    <h6 class="m-0 font-weight-bold text-success">
        Data Rekap Produksi Desa
    </h6>

    <div class="d-flex gap-2">

        <a href="{{ route('rekap.desa.pdf') }}"
            class="btn btn-danger btn-sm">
            <i class="fas fa-file-pdf"></i> Export PDF
        </a>

        <a href="{{ route('rekap.desa.excel') }}"
            class="btn btn-success btn-sm">
            <i class="fas fa-file-excel"></i> Export Excel
        </a>

    </div>

</div>

{{-- Statistik --}}
<div class="row">

    {{-- Total Desa --}}
    <div class="col-xl-3 col-md-6 mb-4">

        <div class="card border-left-primary shadow h-100 py-2">

            <div class="card-body">

                <div class="row no-gutters align-items-center">

                    <div class="col mr-2">

                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Desa
                        </div>

                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $rekap->count() }}
                        </div>

                    </div>

                    <div class="col-auto">
                        <i class="fas fa-map fa-2x text-gray-300"></i>
                    </div>

                </div>

            </div>

        </div>

    </div>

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

</div>

{{-- Table Rekap --}}
<div class="card shadow mb-4">

    <div class="card-header py-3">

        <h6 class="m-0 font-weight-bold text-success">
            Data Rekap Produksi Desa
        </h6>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead class="bg-success text-white">

                    <tr>

                        <th>No</th>
                        <th>Nama Desa</th>
                        <th>Total Petani</th>
                        <th>Total Produksi</th>
                        <th>Disalurkan ke Dinas</th>
                        <th>Dijual Sendiri</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($rekap as $data)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $data->alamat }}</td>

                            <td>{{ $data->total_petani }}</td>

                            <td>{{ number_format($data->total_produksi) }} Kg</td>

                            <td>{{ number_format($data->total_dinas) }} Kg</td>

                            <td>{{ number_format($data->total_jual) }} Kg</td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6" class="text-center">
                                Data rekap desa belum tersedia
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection