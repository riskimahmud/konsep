@extends('layouts.auth')

@section('content')
    @if (session('status'))
        <div class="alert alert-success" role="alert">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="input-group input-group-sm mb-3">
            <input name="email" value="{{ old('email') }}" required autofocus type="text"
                class="form-control @error('email') is-invalid @enderror" placeholder="Email/Phone Number">
            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-phone"></span> &nbsp;&nbsp;<span class="fas fa-envelope"></span>
                </div>
            </div>
            @error('email')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <div class="row">
            <!-- /.col -->
            <div class="col-12">
                <button type="submit" class="btn bg-{{ ApplicationHelper::color() }} btn-block btn-sm"></span><span
                        class="fas fa-paper-plane"></span> Send Reset Link</button>
            </div>
            <!-- /.col -->
        </div>
        <hr>
    </form>
    <div class="row">
        <div class="col-12 col-lg-6">
            <p class="mb-1">
                <a href="{{ route('login') }}" type="button"
                    class="btn bg-{{ ApplicationHelper::color() }} btn-block btn-sm"></span><span
                        class="fas fa-sign-in-alt"></span> Sign In</a>
            </p>
        </div>
        <div class="col-12 col-lg-6">
            <p class="mb-1">
                <a href="{{ route('register') }}" type="button" class="btn bg-{{ ApplicationHelper::color() }} btn-block btn-sm"></span><span
                        class="fas fa-registered"></span> Register</a>
            </p>
        </div>
    </div>
@endsection
