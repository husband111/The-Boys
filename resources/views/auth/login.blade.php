@extends('layouts.guest')

@section('content')
<section class="py-5 min-vh-100 d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="card p-4 p-md-5 shadow-lg border-0 rounded-4">
                        <div class="card-body">

                            <h2 class="card-title text-center mb-2">{{ __('Login') }}</h2>
                            <p class="text-center text-muted">Welcome back! Enter your details below.</p>

                            <div class="mb-2">
                                <label for="email" class="form-label text-black lg">{{ __('Email') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 @error('email') border-danger @enderror">
                                        <i class="lni lni-envelope text-primary"></i>
                                    </span>
                                    <input id="email" type="email" class="form-control ps-0 border-start-0 @error('email') is-invalid border-danger @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="email@gmail.com">

                                    @error('email')
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label text-black lg">{{ __('Password') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 @error('password') border-danger @enderror">
                                        <i class="lni lni-key text-primary"></i>
                                    </span>
                                    <input id="password" type="password" class="form-control ps-0 border-start-0 @error('password') is-invalid border-danger @enderror" name="password" required autocomplete="current-password" placeholder="Enter your password">

                                    @error('password')
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                    <label class="form-check-label small text-black" for="remember">
                                        {{ __('Remember Me') }}
                                    </label>
                                </div>

                                @if (Route::has('password.request'))
                                <a class="text-decoration-none small text-danger" href="{{ route('password.request') }}">
                                    {{ __('Forgot Password?') }}
                                </a>
                                @endif
                            </div>

                            <div class="mb-3">
                                <button type="submit" class="btn btn-danger rounded-pill w-100 py-2">
                                    {{ __('Login') }}
                                </button>
                            </div>

                            @if (Route::has('register'))
                            <div class="mb-0">
                                <a href="{{ route('register') }}" class="btn btn-outline-danger rounded-pill w-100 py-2">
                                    {{ __('Sign Up') }}
                                </a>
                            </div>
                            @endif
                            {{-- END: Tombol Daftar Akun Baru --}}

                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection