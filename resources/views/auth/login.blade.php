@extends('layouts.auth')

@section('content')
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="input-group input-group-sm mb-3">
            <input name="email" value="{{ old('email') }}" required autofocus type="text"
                class="form-control @error('email') is-invalid @enderror" placeholder="Email/Phone Number">
            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fab fa-whatsapp-square"></span> &nbsp;&nbsp;<span class="fas fa-envelope"></span>
                </div>
            </div>
            @error('email')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
        <div class="input-group input-group-sm mb-3">
            <input id="myPassword" type="password" class="form-control form-control-sm @error('password') is-invalid @enderror"
                name="password" required autocomplete="current-password" placeholder="Password">
            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-eye" onclick="myFunction()" id="myEye"></span> &nbsp;&nbsp;<span
                        class="fas fa-lock"></span>
                </div>
            </div>
            @error('password')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
        <div class="row">
            <!-- /.col -->
            <div class="col-12">
                <button type="submit" class="btn bg-{{ ApplicationHelper::color() }} btn-block btn-sm"></span><span
                        class="fas fa-sign-in-alt"></span> Sign
                    In</button>
            </div>
            <!-- /.col -->
        </div>
        <hr>
    </form>

    <div class="row">
        <div class="col-12 col-lg-6">
            <p class="mb-1">
                <a href="{{ route('register') }}" type="button" class="btn bg-{{ ApplicationHelper::color() }} btn-block btn-sm"></span><span
                        class="fas fa-registered"></span> Register</a>
            </p>
        </div>
        <div class="col-12 col-lg-6">
            <p class="mb-0">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" type="button"
                        class="btn bg-{{ ApplicationHelper::color() }} btn-block btn-sm"></span><span
                            class="fas fa-sync-alt"></span> Reset Password</a>
                @endif
            </p>
        </div>
    </div>
@endsection
@push('javascripts')
    <script>
        function myFunction() {
            var x = document.getElementById("myPassword");
            var y = document.getElementById("myEye");
            if (x.type === "password") {
                x.type = "text";
                y.className = "fas fa-eye-slash";
            } else {
                x.type = "password";
                y.className = "fas fa-eye";
            }
        }

    </script>
@endpush
