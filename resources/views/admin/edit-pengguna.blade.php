@extends('layouts.app')

@section('title', 'Edit Pengguna')

@section('content')

<div class="card shadow">

    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-warning">
            Edit Pengguna
        </h6>
    </div>

    <div class="card-body">

        <form action="{{ route('admin.update-pengguna', $user->id) }}"
            method="POST">

            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama</label>
                <input type="text"
                    name="nama"
                    value="{{ $user->nama }}"
                    class="form-control">
            </div>

            <div class="form-group">
                <label>Username</label>
                <input type="text"
                    name="username"
                    value="{{ $user->username }}"
                    class="form-control">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email"
                    name="email"
                    value="{{ $user->email }}"
                    class="form-control">
            </div>

            <div class="form-group">
                <label>No HP</label>
                <input type="text"
                    name="no_hp"
                    value="{{ $user->no_hp }}"
                    class="form-control">
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat"
                    class="form-control">{{ $user->alamat }}</textarea>
            </div>

            <div class="form-group">
                <label>Role</label>

                <select name="role"
                    class="form-control">

                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>
                        Admin
                    </option>

                    <option value="dinas" {{ $user->role == 'dinas' ? 'selected' : '' }}>
                        Dinas
                    </option>

                    <option value="petani" {{ $user->role == 'petani' ? 'selected' : '' }}>
                        Petani
                    </option>

                </select>

            </div>

            <button type="submit"
                class="btn btn-warning">

                <i class="fas fa-save"></i>
                Update

            </button>
            <a href="{{ route('admin.pengguna') }}"
        class="btn btn-secondary">

        <i class="fas fa-arrow-left"></i>
        Kembali

    </a>

        </form>

    </div>

</div>

@endsection