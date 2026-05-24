@extends('layouts.app')

@section('title', 'Tambah Petani')

@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">

    <h1 class="h3 mb-0 text-gray-800">
        Tambah Petani
    </h1>

</div>

<div class="card shadow mb-4">

    <div class="card-header py-3">

        <h6 class="m-0 font-weight-bold text-success">
            Form Tambah Petani
        </h6>

    </div>

    <div class="card-body">

        @if($errors->any())

            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>

        @endif

        <form action="{{ route('admin.simpan-petani') }}" method="POST">

            @csrf

            {{-- Nama --}}
            <div class="form-group">

                <label>Nama Petani</label>

                <input type="text"
                    name="nama"
                    class="form-control"
                    required>

            </div>

            {{-- Username --}}
            <div class="form-group">

                <label>Username</label>

                <input type="text"
                    name="username"
                    class="form-control"
                    required>

            </div>

            {{-- Email --}}
            <div class="form-group">

                <label>Email</label>

                <input type="email"
                    name="email"
                    class="form-control"
                    required>

            </div>

            {{-- No HP --}}
            <div class="form-group">

                <label>No HP</label>

                <input type="text"
                    name="no_hp"
                    class="form-control"
                    placeholder="08xxxxxxxxxx"
                    required>

            </div>

            {{-- Alamat --}}
            <div class="form-group">

                <label>Alamat</label>

                <textarea
                    name="alamat"
                    rows="4"
                    class="form-control"
                    placeholder="Masukkan alamat lengkap"
                    required></textarea>

            </div>

            {{-- Password --}}
            <div class="form-group">

                <label>Password</label>

                <input type="password"
                    name="password"
                    class="form-control"
                    required>

            </div>

            <button type="submit" class="btn btn-success">

                <i class="fas fa-save"></i>
                Simpan Data

            </button>
            <a href="{{ route('admin.data-petani') }}"
                class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@endsection