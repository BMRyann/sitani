@extends('layouts.app')

@section('title', 'Profil Admin')

@section('content')

<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">

        <h1 class="h3 mb-0 text-gray-800">
            Profil Admin
        </h1>

    </div>

    <div class="row">

        {{-- Profile --}}
        <div class="col-lg-4 mb-4">

            <div class="card shadow border-left-danger h-100">

                <div class="card-body text-center">

                    <div class="mb-4">

                        <img src="https://ui-avatars.com/api/?name={{ Auth::user()->nama }}&background=dc3545&color=fff&size=150"
                            class="rounded-circle shadow"
                            width="130">

                    </div>

                    <h4 class="font-weight-bold text-gray-800">
                        {{ Auth::user()->nama }}
                    </h4>

                    <p class="text-danger font-weight-bold mb-1">
                        Administrator Sistem
                    </p>

                    <span class="badge badge-danger px-3 py-2">
                        Role Admin
                    </span>

                    <div class="mt-3">

                        <button class="btn btn-danger btn-sm"
                            data-toggle="modal"
                            data-target="#editProfilModal">

                            <i class="fas fa-edit"></i>
                            Edit Profil
                        </button>

                    </div>

                    <hr>

                    <div class="text-left mt-4">

                        <p>
                            <i class="fas fa-user text-danger mr-2"></i>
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
                            <i class="fas fa-map-marker-alt text-success mr-2"></i>
                            <strong>Alamat :</strong>
                            {{ Auth::user()->alamat ?? '-' }}
                        </p>

                    </div>

                </div>

            </div>

        </div>

        {{-- Info --}}
        <div class="col-lg-8">

            <div class="card shadow">

                <div class="card-header py-3">

                    <h6 class="m-0 font-weight-bold text-danger">
                        Informasi Administrator
                    </h6>

                </div>

                <div class="card-body">

                    <p class="text-gray-700 mb-3">
                        Halaman profil administrator digunakan
                        untuk mengelola akun admin,
                        mengawasi sistem,
                        serta memonitor keseluruhan aktivitas aplikasi.
                    </p>

                    <p class="text-gray-700 mb-0">
                        Administrator memiliki akses penuh
                        terhadap pengelolaan data pengguna,
                        data pertanian,
                        serta sistem monitoring aplikasi Sitani Digital.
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

        <form action="{{ route('admin.update-profil') }}"
    method="POST">

                @csrf
                @method('PUT')

                <div class="modal-header bg-danger text-white">

                    <h5 class="modal-title">
                        Edit Profil Admin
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
                        class="btn btn-danger">

                        <i class="fas fa-save"></i>
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection