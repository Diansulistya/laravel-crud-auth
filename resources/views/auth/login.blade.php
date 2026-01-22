@extends('layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-4">
        <div class="card card-soft p-4">

            <h5 class="fw-bold mb-3 text-center">Login</h5>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           required autofocus>
                </div>

                <div class="mb-3">
                    <label>Password</label>
                    <input type="password"
                           name="password"
                           class="form-control"
                           required>
                </div>

                <button class="btn btn-green w-100 mb-2">
                    Login
                </button>

                <div class="text-center">
                    <a href="{{ route('register') }}" class="text-success">
                        Daftar akun baru
                    </a>
                </div>
            </form>

        </div>
    </div>
</div>

@endsection
