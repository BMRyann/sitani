@extends('layouts.app')

@section('title', 'Data Produksi')

@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">

    <h1 class="h3 mb-0 text-gray-800">
        Data Produksi
    </h1>

</div>

<div class="card shadow mb-4">

    <div class="card-header py-3">

        <h6 class="m-0 font-weight-bold text-success">
            Data Hasil Produksi Jagung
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

                    @php
                        $panens = \App\Models\Panen::latest()->get();
                    @endphp

                    @forelse($panens as $panen)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $panen->user->nama ?? '-' }}</td>

                            <td>
                                {{ \Carbon\Carbon::parse($panen->tanggal_panen)->format('d-m-Y') }}
                            </td>

                            <td>{{ $panen->total_panen }} Kg</td>

                            <td>{{ $panen->hasil_dinas }} Kg</td>

                            <td>{{ $panen->hasil_jual }} Kg</td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6" class="text-center">
                                Data produksi belum tersedia
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection