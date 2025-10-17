@extends('layouts.auth')

@section('content')
    <form method="POST" action="{{ route('password.update') }}">
        @csrf

        {{-- <input type="hidden" name="token" value="{{ $token }}"> --}}
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="input-group mb-3">
            <input name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus type="email"
                class="form-control @error('email') is-invalid @enderror" placeholder="Email Address">
            <div class="input-group-append">
                <div class="input-group-text"><span class="fas fa-envelope"></span>
                </div>
            </div>
            @error('email')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <div class="input-group mb-3">
            <input id="myPassword" type="password" class="form-control @error('password') is-invalid @enderror"
                name="password" required autocomplete="new-password" placeholder="Password">
            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-eye" onclick="myFunctionPassword()" id="myEyePassword"></span> &nbsp;&nbsp;<span
                        class="fas fa-lock"></span>
                </div>
            </div>
            @error('password')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <div class="input-group mb-3">
            <input id="myConfirmPassword" type="password"
                class="form-control @error('password_confirmation') is-invalid @enderror" name="password_confirmation"
                required autocomplete="new-password" placeholder="Confirm Password">
            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-eye" onclick="myFunctionConfirmPassword()" id="myEyeConfirmPassword"></span>
                    &nbsp;&nbsp;<span class="fas fa-lock"></span>
                </div>
            </div>
            @error('password_confirmation')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <div class="row">
            <!-- /.col -->
            <div class="col-12">
                <button type="submit" class="btn bg-{{ ApplicationHelper::color() }} btn-block"></span><span
                        class="fas fa-registered"></span> Reset Password</button>
            </div>
            <!-- /.col -->
        </div>
        <hr>
    </form>
    <div class="row">
        <div class="col-12 col-lg-6">
            <p class="mb-1">
                <a href="{{ route('login') }}" type="button"
                    class="btn bg-{{ ApplicationHelper::color() }} btn-block"></span><span
                        class="fas fa-sign-in-alt"></span> Sign In</a>
            </p>
        </div>
        <div class="col-12 col-lg-6">
            <p class="mb-1">
                <a href="{{ route('register') }}" type="button"
                    class="btn bg-{{ ApplicationHelper::color() }} btn-block"></span><span
                        class="fas fa-registered"></span> Register</a>
            </p>
        </div>
    </div>
@endsection
@push('javascripts')
    <script>
        function myFunctionPassword() {
            var x = document.getElementById("myPassword");
            var y = document.getElementById("myEyePassword");
            if (x.type === "password") {
                x.type = "text";
                y.className = "fas fa-eye-slash";
            } else {
                x.type = "password";
                y.className = "fas fa-eye";
            }
        }

        function myFunctionConfirmPassword() {
            var x = document.getElementById("myConfirmPassword");
            var y = document.getElementById("myEyeConfirmPassword");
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
