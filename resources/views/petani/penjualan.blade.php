@extends('layouts.app')

@section('title', 'Penjualan')

@section('content')

@php

    use App\Models\Panen;

    $penjualans = Panen::where('user_id', Auth::id())
                    ->latest()
                    ->get();

@endphp

<div class="d-sm-flex align-items-center justify-content-between mb-4">

    <h1 class="h3 mb-0 text-gray-800">
        Data Penjualan Jagung
    </h1>

</div>

<div class="card shadow mb-4">

    <div class="card-header py-3">

        <h6 class="m-0 font-weight-bold text-success">
            Penjualan & Penyaluran Hasil Panen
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
                        <th>Dijual sendiri</th>
                        <th>Disalurkan ke Dinas</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($penjualans as $item)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ \Carbon\Carbon::parse($item->tanggal_panen)->format('d M Y') }}
                            </td>

                            <td>
                                {{ number_format($item->total_panen) }} Kg
                            </td>

                            <td>
                                {{ number_format($item->hasil_jual) }} Kg
                            </td>

                            <td>
                                {{ number_format($item->hasil_dinas) }} Kg
                            </td>                            

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6" class="text-center">
                                Data penjualan belum tersedia
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection