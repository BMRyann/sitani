@extends('layouts.app')

@section('title', 'Profil Petani')

@section('content')

<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">

        <h1 class="h3 mb-0 text-gray-800">
            Profil Petani
        </h1>

    </div>

    <div class="row">

        <div class="col-lg-4 mb-4">

            <div class="card shadow border-left-success h-100">

                <div class="card-body text-center">

                    <div class="mb-4">

                        <img src="https://ui-avatars.com/api/?name={{ Auth::user()->nama }}&background=28a745&color=fff&size=150"
                            class="rounded-circle shadow"
                            width="130">

                    </div>

                    <h4 class="font-weight-bold text-gray-800">
                        {{ Auth::user()->nama }}
                    </h4>

                    <p class="text-success font-weight-bold mb-1">
                        Petani Jagung
                    </p>

                    <span class="badge badge-success px-3 py-2">
                        Role Petani
                    </span>

                    <div class="mt-3">

                        <button class="btn btn-success btn-sm"
                            data-toggle="modal"
                            data-target="#editProfilModal">

                            <i class="fas fa-edit"></i>
                            Edit Profil
                        </button>

                    </div>

                    <hr>

                    <div class="text-left mt-4">

                        <p>
                            <i class="fas fa-user text-success mr-2"></i>
                            <strong>Username :</strong>
                            {{ Auth::user()->username }}
                        </p>

                        <p>
                            <i class="fas fa-envelope text-primary mr-2"></i>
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

        <div class="col-lg-8">

            <div class="card shadow">

                <div class="card-header py-3">

                    <h6 class="m-0 font-weight-bold text-success">
                        Informasi Petani
                    </h6>

                </div>

                <div class="card-body">

                    <p class="text-gray-700 mb-3">
                        Halaman profil petani digunakan untuk
                        melihat identitas pengguna,
                        serta mengelola akun petani
                        dalam sistem Sitani Digital.
                    </p>

                    <p class="text-gray-700 mb-0">
                        Sistem membantu petani
                        dalam memonitor hasil panen,
                        distribusi hasil,
                        dan pengelolaan data pertanian.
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

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <form action="{{ route('petani.updateProfil') }}"
                method="POST">

                @csrf
                @method('PUT')

                <div class="modal-header bg-success text-white">

                    <h5 class="modal-title">
                        Edit Profil Petani
                    </h5>

                    <button type="button"
                        class="close text-white"
                        data-dismiss="modal">

                        <span>&times;</span>

                    </button>

                </div>

                <div class="modal-body">

                    <div class="row">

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

                        <div class="col-md-6">

                            <div class="form-group">

                                <label>No HP</label>

                                <input type="text"
                                    name="no_hp"
                                    class="form-control"
                                    value="{{ Auth::user()->no_hp }}">

                            </div>

                        </div>

                        <div class="col-md-12">

                            <div class="form-group">

                                <label>Alamat</label>

                                <textarea name="alamat"
                                    class="form-control"
                                    rows="3">{{ Auth::user()->alamat }}</textarea>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="form-group">

                                <label>Password Baru</label>

                                <input type="password"
                                    name="password"
                                    class="form-control">

                            </div>

                        </div>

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
                        class="btn btn-success">

                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection