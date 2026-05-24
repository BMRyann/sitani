@extends('layouts.app')

@section('title', 'Data Pengguna')

@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">

    <h1 class="h3 mb-0 text-gray-800">
        Data Pengguna
    </h1>

    <a href="{{ route('admin.tambah-pengguna') }}"
        class="btn btn-success shadow-sm">

        <i class="fas fa-plus fa-sm text-white-50"></i>
        Tambah Pengguna

    </a>

</div>

@if(session('success'))

    <div class="alert alert-success">
        {{ session('success') }}
    </div>

@endif

<div class="card shadow mb-4">

    <div class="card-header py-3">

        <h6 class="m-0 font-weight-bold text-success">
            Seluruh Data Pengguna
        </h6>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead class="bg-success text-white">

                    <tr>

                        <th width="5%">No</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th width="18%">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($users as $user)

                        <tr>

                            <td>
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                {{ $user->nama }}
                            </td>

                            <td>
                                {{ $user->username }}
                            </td>

                            <td>
                                {{ $user->email }}
                            </td>

                            <td>

                                @if($user->role == 'admin')

                                    <span class="badge badge-danger">
                                        Admin
                                    </span>

                                @elseif($user->role == 'dinas')

                                    <span class="badge badge-primary">
                                        Dinas
                                    </span>

                                @else

                                    <span class="badge badge-success">
                                        Petani
                                    </span>

                                @endif

                            </td>

                            <td>

                                {{-- Edit --}}
                                <a href="{{ route('admin.edit-pengguna', $user->id) }}"
                                    class="btn btn-warning btn-sm">

                                    <i class="fas fa-edit"></i>

                                </a>

                                {{-- Hapus --}}
                                <form action="{{ route('admin.hapus-pengguna', $user->id) }}"
                                    method="POST"
                                    class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin ingin menghapus pengguna ini?')">

                                        <i class="fas fa-trash"></i>

                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6" class="text-center">
                                Data pengguna belum tersedia
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection