@extends('layouts.app')

@section('title', 'Input Produksi')

@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">

    <h1 class="h3 mb-0 text-gray-800">
        Input Hasil Produksi
    </h1>

</div>

{{-- Alert Success --}}
@if(session('success'))

    <div class="alert alert-success">
        {{ session('success') }}
    </div>

@endif

{{-- Alert Error --}}
@if($errors->any())

    <div class="alert alert-danger">
        {{ $errors->first() }}
    </div>

@endif

<div class="card shadow mb-4">

    <div class="card-header py-3">

        <h6 class="m-0 font-weight-bold text-success">
            Form Input Produksi Jagung
        </h6>

    </div>

    <div class="card-body">

        <form action="{{ route('petani.input-produksi.store') }}" method="POST">

            @csrf

            {{-- Nama Petani --}}
            <div class="form-group">

                <label>Nama Petani</label>

                <input type="text"
                    class="form-control"
                    value="{{ Auth::user()->nama }}"
                    readonly>

            </div>

            {{-- Tanggal Panen --}}
            <div class="form-group">

                <label>Tanggal Panen</label>

                <input type="date"
                    name="tanggal_panen"
                    class="form-control"
                    required>

            </div>

            {{-- Total Panen --}}
            <div class="form-group">

                <label>Total Panen (Kg)</label>

                <input type="number"
                    name="total_panen"
                    class="form-control"
                    placeholder="Masukkan total panen"
                    required>

            </div>

            {{-- Hasil Dinas --}}
            <div class="form-group">

                <label>Hasil Untuk Dinas (Kg)</label>

                <input type="number"
                    name="hasil_dinas"
                    class="form-control"
                    placeholder="Masukkan hasil untuk dinas"
                    required>

            </div>

            {{-- Hasil Jual --}}
            <div class="form-group">

                <label>Hasil Dijual (Kg)</label>

                <input type="number"
                    name="hasil_jual"
                    class="form-control"
                    placeholder="Masukkan hasil jual"
                    required>

            </div>

            <button type="submit" class="btn btn-success">

                <i class="fas fa-save"></i>
                Simpan Data

            </button>

        </form>

    </div>

</div>

{{-- Data Produksi --}}
<div class="card shadow mb-4">

    <div class="card-header py-3">

        <h6 class="m-0 font-weight-bold text-primary">
            Riwayat Produksi Saya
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
                        <th>Hasil Dinas</th>
                        <th>Hasil Jual</th>
                    </tr>

                </thead>

                <tbody>

                    @php
                        $panens = \App\Models\Panen::where('user_id', Auth::id())->get();
                    @endphp

                    @forelse($panens as $panen)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $panen->tanggal_panen }}</td>

                            <td>{{ $panen->total_panen }} Kg</td>

                            <td>{{ $panen->hasil_dinas }} Kg</td>

                            <td>{{ $panen->hasil_jual }} Kg</td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5" class="text-center">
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