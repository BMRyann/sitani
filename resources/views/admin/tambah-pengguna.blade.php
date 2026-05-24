@extends('layouts.app')

@section('title', 'Tambah Pengguna')

@section('content')

<div class="card shadow">

    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-success">
            Tambah Pengguna
        </h6>
    </div>

    <div class="card-body">

        <form action="{{ route('admin.simpan-pengguna') }}"
            method="POST">

            @csrf

            <div class="form-group">
                <label>Nama</label>
                <input type="text"
                    name="nama"
                    class="form-control">
            </div>

            <div class="form-group">
                <label>Username</label>
                <input type="text"
                    name="username"
                    class="form-control">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email"
                    name="email"
                    class="form-control">
            </div>

            <div class="form-group">
                <label>No HP</label>
                <input type="text"
                    name="no_hp"
                    class="form-control">
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat"
                    class="form-control"></textarea>
            </div>

            <div class="form-group">
                <label>Role</label>

                <select name="role"
                    class="form-control">

                    <option value="admin">Admin</option>
                    <option value="dinas">Dinas</option>
                    <option value="petani">Petani</option>

                </select>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password"
                    name="password"
                    class="form-control">
            </div>

            <button type="submit"
                class="btn btn-success">

                <i class="fas fa-save"></i>
                Simpan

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