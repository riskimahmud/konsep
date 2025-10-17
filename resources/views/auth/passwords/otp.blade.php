@extends('layouts.auth')

@section('content')
    @if (session('failed'))
        <div class="alert alert-danger" role="alert">
            {{ session('failed') }}
        </div>
    @endif
    @if (session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif
    <form method="POST" action="{{ route('otp.check') }}">
        @csrf
        <div class="input-group input-group-sm mb-3">
            <input name="otp" value="{{ old('otp') }}" required autofocus type="number"
                class="form-control @error('otp') is-invalid @enderror" placeholder="OTP Code">
            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-user-secret"></span>
                </div>
            </div>
            @error('otp')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
        <p class="mb-1 text-center">
            <a href="{{ route('otp.send') }}" class="text-{{ ApplicationHelper::color()}}">Send OTP Code</a>
        </p>
        <div class="row">
            <!-- /.col -->
            <div class="col-12">
                <button type="submit" class="btn bg-{{ ApplicationHelper::color() }} btn-block btn-sm"></span><span
                        class="fas fa-sign-in-alt"></span> Submit</button>
            </div>
            <!-- /.col -->
        </div>
        <hr>
    </form>

    <div class="row">
        <div class="col-12 col-lg-12">
            <p class="mb-1">
                <a href="{{ route('logout') }}" onclick="event.preventDefault();
                                      document.getElementById('logout-form').submit();" type="button"
                    class="btn bg-{{ ApplicationHelper::color() }} btn-block btn-sm"></span><span
                        class="fas fa-sign-out-alt"></span> Logout</a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
            </p>
        </div>
    </div>
@endsection
