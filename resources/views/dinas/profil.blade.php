{{-- resources/views/dinas/profil.blade.php --}}

@extends('layouts.app')

@section('title', 'Profil Dinas')

@section('content')

<div class="container-fluid">

    {{-- Heading --}}
    <div class="d-sm-flex align-items-center justify-content-between mb-4">

        <h1 class="h3 mb-0 text-gray-800">
            Profil Dinas
        </h1>

    </div>

    <div class="row">

        {{-- Profile Card --}}
        <div class="col-lg-4 mb-4">

            <div class="card shadow border-left-primary h-100">

                <div class="card-body text-center">

                    {{-- Avatar --}}
                    <div class="mb-4">

                        <img src="https://ui-avatars.com/api/?name={{ Auth::user()->nama }}&background=0D8ABC&color=fff&size=150"
                            class="rounded-circle shadow"
                            width="130">

                    </div>

                    <h4 class="font-weight-bold text-gray-800">
                        {{ Auth::user()->nama }}
                    </h4>

                    <p class="text-primary font-weight-bold mb-1">
                        Dinas Pertanian
                    </p>

                    <span class="badge badge-primary px-3 py-2">
                        Role Dinas
                    </span>
                    <div class="mt-3">
    <button class="btn btn-primary btn-sm"
        data-toggle="modal"
        data-target="#editProfilModal">

        <i class="fas fa-edit"></i>
        Edit Profil
    </button>
</div>

                    <hr>

                    <div class="text-left mt-4">

                        <p>
                            <i class="fas fa-user text-primary mr-2"></i>
                            <strong>Username :</strong>
                            {{ Auth::user()->username }}
                        </p>

                        <p>
                            <i class="fas fa-envelope text-success mr-2"></i>
                            <strong>Email :</strong>
                            {{ Auth::user()->email }}
                        </p>

                        <p>
                            <i class="fas fa-phone text-warning mr-2"></i>
                            <strong>No HP :</strong>
                            {{ Auth::user()->no_hp ?? '-' }}
                        </p>

                        <p>
                            <i class="fas fa-map-marker-alt text-danger mr-2"></i>
                            <strong>Alamat :</strong>
                            {{ Auth::user()->alamat ?? '-' }}
                        </p>

                    </div>

                </div>

            </div>

        </div>

        {{-- Statistik --}}
        <div class="col-lg-8">

            <div class="row">

                {{-- Total Petani --}}
                <div class="col-md-6 mb-4">

                    <div class="card shadow border-left-success h-100 py-2">

                        <div class="card-body">

                            <div class="row no-gutters align-items-center">

                                <div class="col mr-2">

                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Total Petani
                                    </div>

                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ \App\Models\User::where('role', 'petani')->count() }}
                                    </div>

                                </div>

                                <div class="col-auto">
                                    <i class="fas fa-users fa-2x text-gray-300"></i>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                {{-- Total Produksi --}}
                <div class="col-md-6 mb-4">

                    <div class="card shadow border-left-primary h-100 py-2">

                        <div class="card-body">

                            <div class="row no-gutters align-items-center">

                                <div class="col mr-2">

                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Total Produksi
                                    </div>

                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ number_format(\App\Models\Panen::sum('total_panen')) }} Kg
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
                <div class="col-md-6 mb-4">

                    <div class="card shadow border-left-info h-100 py-2">

                        <div class="card-body">

                            <div class="row no-gutters align-items-center">

                                <div class="col mr-2">

                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        Total Penyaluran Dinas
                                    </div>

                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ number_format(\App\Models\Panen::sum('hasil_dinas')) }} Kg
                                    </div>

                                </div>

                                <div class="col-auto">
                                    <i class="fas fa-truck fa-2x text-gray-300"></i>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                {{-- Total Penjualan --}}
                <div class="col-md-6 mb-4">

                    <div class="card shadow border-left-warning h-100 py-2">

                        <div class="card-body">

                            <div class="row no-gutters align-items-center">

                                <div class="col mr-2">

                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                        Total Penjualan
                                    </div>

                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ number_format(\App\Models\Panen::sum('hasil_jual')) }} Kg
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

            {{-- Informasi --}}
            <div class="card shadow">

                <div class="card-header py-3">

                    <h6 class="m-0 font-weight-bold text-primary">
                        Informasi Dinas
                    </h6>

                </div>

                <div class="card-body">

                    <p class="text-gray-700 mb-3">
                        Halaman profil dinas digunakan untuk memantau
                        keseluruhan aktivitas produksi jagung,
                        penyaluran hasil panen ke dinas,
                        serta monitoring distribusi hasil penjualan petani.
                    </p>

                    <p class="text-gray-700 mb-0">
                        Sistem Sitani Digital membantu dinas pertanian
                        dalam melakukan pengawasan data pertanian secara
                        real-time dan terintegrasi.
                    </p>

                </div>

            </div>

        </div>

    </div>

</div>
{{-- Modal Edit Profil --}}
<div class="modal fade"
    id="editProfilModal"
    tabindex="-1"
    role="dialog">

    <div class="modal-dialog modal-lg" role="document">

        <div class="modal-content">

            <form action="{{ route('dinas.updateProfil') }}"
                method="POST">

                @csrf
                @method('PUT')

                <div class="modal-header bg-primary text-white">

                    <h5 class="modal-title">
                        Edit Profil Dinas
                    </h5>

                    <button type="button"
                        class="close text-white"
                        data-dismiss="modal">

                        <span>&times;</span>

                    </button>

                </div>

                <div class="modal-body">

                    <div class="row">

                        {{-- Nama --}}
                        <div class="col-md-6">

                            <div class="form-group">

                                <label>Nama</label>

                                <input type="text"
                                    name="nama"
                                    class="form-control"
                                    value="{{ Auth::user()->nama }}"
                                    required>

                            </div>

                        </div>

                        {{-- Username --}}
                        <div class="col-md-6">

                            <div class="form-group">

                                <label>Username</label>

                                <input type="text"
                                    name="username"
                                    class="form-control"
                                    value="{{ Auth::user()->username }}"
                                    required>

                            </div>

                        </div>

                        {{-- Email --}}
                        <div class="col-md-6">

                            <div class="form-group">

                                <label>Email</label>

                                <input type="email"
                                    name="email"
                                    class="form-control"
                                    value="{{ Auth::user()->email }}"
                                    required>

                            </div>

                        </div>

                        {{-- No HP --}}
                        <div class="col-md-6">

                            <div class="form-group">

                                <label>No HP</label>

                                <input type="text"
                                    name="no_hp"
                                    class="form-control"
                                    value="{{ Auth::user()->no_hp }}">

                            </div>

                        </div>

                        {{-- Alamat --}}
                        <div class="col-md-12">

                            <div class="form-group">

                                <label>Alamat</label>

                                <textarea name="alamat"
                                    class="form-control"
                                    rows="3">{{ Auth::user()->alamat }}</textarea>

                            </div>

                        </div>

                        {{-- Password --}}
                        <div class="col-md-6">

                            <div class="form-group">

                                <label>Password Baru</label>

                                <input type="password"
                                    name="password"
                                    class="form-control">

                                <small class="text-muted">
                                    Kosongkan jika tidak ingin mengganti password
                                </small>

                            </div>

                        </div>

                        {{-- Konfirmasi Password --}}
                        <div class="col-md-6">

                            <div class="form-group">

                                <label>Konfirmasi Password</label>

                                <input type="password"
                                    name="password_confirmation"
                                    class="form-control">

                            </div>

                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                        class="btn btn-secondary"
                        data-dismiss="modal">

                        Batal
                    </button>

                    <button type="submit"
                        class="btn btn-primary">

                        <i class="fas fa-save"></i>
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection