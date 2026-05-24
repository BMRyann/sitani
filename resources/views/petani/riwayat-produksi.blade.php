@extends('layouts.app')

@section('title', 'Riwayat Produksi')

@section('content')

@php

    use App\Models\Panen;

    $panens = Panen::where('user_id', Auth::id())
                ->latest()
                ->get();

    $totalProduksi = Panen::where('user_id', Auth::id())
                        ->sum('total_panen');

@endphp

<div class="d-sm-flex align-items-center justify-content-between mb-4">

    <h1 class="h3 mb-0 text-gray-800">
        Riwayat Produksi
    </h1>

</div>

{{-- CARD TOTAL --}}
<div class="row">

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

</div>

{{-- TABEL --}}
<div class="card shadow mb-4">

    <div class="card-header py-3">

        <h6 class="m-0 font-weight-bold text-success">
            Riwayat Hasil Panen
        </h6>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead class="bg-success text-white">

                    <tr>
                        <th>No</th>
                        <th>Tanggal Panen</th>
                        <th>Total Panen</th>
                        <th>Disalurkan ke Dinas</th>
                        <th>Dijual Sendiri</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($panens as $panen)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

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

                            <td colspan="6" class="text-center">
                                Data riwayat produksi belum tersedia
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection