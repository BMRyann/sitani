@extends('layouts.app')

@section('title', 'Ubah Password')

@section('content')

<div class="container mt-5">

    <div class="card shadow col-md-6 mx-auto border-0 rounded-lg">

        <div class="card-header bg-success text-white text-center">
            <h5 class="mb-0">Ubah Password</h5>
        </div>

        <div class="card-body p-4">

            {{-- Success --}}
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Error khusus password lama --}}
@if($errors->has('old_password'))
    <div class="alert alert-danger">
        {{ $errors->first('old_password') }}

        @if(str_contains($errors->first('old_password'), 'Terlalu banyak'))
            <br>
            <a href="{{ route('password.request') }}" class="text-danger fw-bold">
                Klik di sini untuk reset password
            </a>
        @endif
    </div>
@endif

{{-- Error lainnya --}}
@if($errors->any() && !$errors->has('old_password'))
    <div class="alert alert-danger">
        {{ $errors->first() }}
    </div>
@endif

            <form method="POST" action="{{ route('password.update') }}">
                @csrf

                {{-- Password Lama --}}
                <div class="mb-3">
                    <label class="form-label">Password Lama</label>

                    <div style="position: relative;">
                        <input type="password" name="old_password" id="old_password"
                            class="form-control"
                            style="padding-right: 45px; height: 45px;" required>

                        <i class="fas fa-eye"
                            id="eye1"
                            onclick="togglePassword('old_password','eye1')"
                            style="
                                position:absolute;
                                right:15px;
                                top:50%;
                                transform:translateY(-50%);
                                cursor:pointer;
                                color:#6c757d;
                            ">
                        </i>
                    </div>
                </div>

                {{-- Password Baru --}}
                <div class="mb-3">
                    <label class="form-label">Password Baru</label>

                    <div style="position: relative;">
                        <input type="password" name="password" id="new_password"
                            class="form-control"
                            style="padding-right: 45px; height: 45px;" required>

                        <i class="fas fa-eye"
                            id="eye2"
                            onclick="togglePassword('new_password','eye2')"
                            style="
                                position:absolute;
                                right:15px;
                                top:50%;
                                transform:translateY(-50%);
                                cursor:pointer;
                                color:#6c757d;
                            ">
                        </i>
                    </div>
                </div>

                {{-- Konfirmasi --}}
                <div class="mb-4">
                    <label class="form-label">Konfirmasi Password</label>

                    <div style="position: relative;">
                        <input type="password" name="password_confirmation" id="confirm_password"
                            class="form-control"
                            style="padding-right: 45px; height: 45px;" required>

                        <i class="fas fa-eye"
                            id="eye3"
                            onclick="togglePassword('confirm_password','eye3')"
                            style="
                                position:absolute;
                                right:15px;
                                top:50%;
                                transform:translateY(-50%);
                                cursor:pointer;
                                color:#6c757d;
                            ">
                        </i>
                    </div>
                </div>

                <button class="btn btn-success w-100 py-2">
                    Simpan Password
                </button>

            </form>

        </div>

    </div>

</div>

{{-- SCRIPT --}}
<script>
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);

        if (input.type === "password") {
            input.type = "text";
            icon.classList.replace("fa-eye", "fa-eye-slash");
        } else {
            input.type = "password";
            icon.classList.replace("fa-eye-slash", "fa-eye");
        }
    }
</script>

@endsection