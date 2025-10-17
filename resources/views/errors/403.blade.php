@extends('layouts.auth')

@section('content')
    <div class="row text-center">
        <div class="col-12 col-lg-12">
            <p class="mb-1">
                <a href="/" type="button" class="btn bg-{{ ApplicationHelper::color() }} btn-block btn-lg"></span><span
                        class="fas fa-grin-tongue-squint"></span> 
                    403 | {{ __('Unauthorized') }}</a>
            </p>
        </div>
    </div>
@endsection
