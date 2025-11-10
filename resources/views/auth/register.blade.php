@extends('layouts.guest')

@section('content')
<section class="py-5 min-vh-100 d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="card p-4 p-md-5 shadow-lg border-0 rounded-4">
                        <div class="card-body">

                            <h2 class="card-title text-center mb-2 fw-bold">{{ __('Sign Up') }}</h2>
                            <p class="text-center text-muted">Register now to start your amazing experience.</p>

                            <div>
                                <label for="name" class="form-label text-black lg">{{ __('Name') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 @error('name') border-danger @enderror">
                                        <i class="lni lni-user text-primary"></i>
                                    </span>
                                    <input id="name" type="text" class="form-control ps-0 border-start-0 @error('name') is-invalid border-danger @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus placeholder="Enter Your Name">

                                    @error('name')
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>

                            <div>
                                <label for="email" class="form-label text-black lg">{{ __('Email') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 @error('email') border-danger @enderror">
                                        <i class="lni lni-envelope text-primary"></i>
                                    </span>
                                    <input id="email" type="email" class="form-control ps-0 border-start-0 @error('email') is-invalid border-danger @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="email@gmail.com">

                                    @error('email')
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>

                            <div>
                                <label for="password" class="form-label text-black lg">{{ __('Password') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 @error('password') border-danger @enderror">
                                        <i class="lni lni-key text-primary"></i>
                                    </span>
                                    <input id="password" type="password" class="form-control ps-0 border-start-0 @error('password') is-invalid border-danger @enderror" name="password" required autocomplete="new-password" placeholder="Password">

                                    @error('password')
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="password-confirm" class="form-label text-black lg">{{ __('Confirm Password') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0">
                                        <i class="lni lni-key text-primary"></i>
                                    </span>
                                    <input id="password-confirm" type="password" class="form-control ps-0 border-start-0" name="password_confirmation" required autocomplete="new-password" placeholder="Confirm Password">
                                </div>
                            </div>

                            <div class="mb-3">
                                <button type="submit" class="btn btn-danger rounded-pill w-100 py-2">
                                    {{ __('Sign Up') }}
                                </button>
                            </div>

                            <div class="text-center">
                                <p class="small text-muted mb-0">
                                    Already have an account?
                                    <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">
                                        {{ __('Login') }}
                                    </a>
                                </p>
                            </div>

                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection