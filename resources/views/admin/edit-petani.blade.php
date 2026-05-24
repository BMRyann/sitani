@extends('layouts.app')

@section('title', 'Edit Petani')

@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">

    <h1 class="h3 mb-0 text-gray-800">
        Edit Data Petani
    </h1>

</div>

<div class="card shadow mb-4">

    <div class="card-header py-3">

        <h6 class="m-0 font-weight-bold text-success">
            Form Edit Petani
        </h6>

    </div>

    <div class="card-body">

        @if($errors->any())

            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>

        @endif

        <form action="{{ route('admin.update-petani', $petani->id) }}"
            method="POST">

            @csrf
            @method('PUT')

            {{-- Nama --}}
            <div class="form-group">

                <label>Nama Petani</label>

                <input type="text"
                    name="nama"
                    value="{{ $petani->nama }}"
                    class="form-control"
                    required>

            </div>

            {{-- Username --}}
            <div class="form-group">

                <label>Username</label>

                <input type="text"
                    name="username"
                    value="{{ $petani->username }}"
                    class="form-control"
                    required>

            </div>

            {{-- Email --}}
            <div class="form-group">

                <label>Email</label>

                <input type="email"
                    name="email"
                    value="{{ $petani->email }}"
                    class="form-control"
                    required>

            </div>

            {{-- No HP --}}
            <div class="form-group">

                <label>No HP</label>

                <input type="text"
                    name="no_hp"
                    value="{{ $petani->no_hp }}"
                    class="form-control"
                    required>

            </div>

            {{-- Alamat --}}
            <div class="form-group">

                <label>Alamat</label>

                <textarea
                    name="alamat"
                    rows="4"
                    class="form-control"
                    required>{{ $petani->alamat }}</textarea>

            </div>

            {{-- Password --}}
            <div class="form-group">

                <label>Password Baru</label>

                <input type="password"
                    name="password"
                    class="form-control">

                <small class="text-muted">
                    Kosongkan jika tidak ingin mengubah password
                </small>

            </div>

            <button type="submit"
                class="btn btn-success">

                <i class="fas fa-save"></i>
                Update Data

            </button>

            <a href="{{ route('admin.data-petani') }}"
                class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@endsection