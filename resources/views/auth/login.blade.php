@extends('layouts.apphome')

@section('content')
<style>
    body {
        background-color: #0067ff33;
        font-family: 'Inter', sans-serif;
    }

    .login-container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 90vh;
    }

    .login-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0px 4px 12px rgba(0,0,0,0.05);
        padding: 2rem;
        width: 400px;
        text-align: center;
    }

    .login-card h1 {
        font-size: 24px;
        font-weight: 700;
        color: #333;
        margin-bottom: 10px;
    }

    .login-card p {
        color: #666;
        font-size: 14px;
        margin-bottom: 20px;
    }

    .form-control {
        height: 45px;
        border-radius: 8px;
        border: 1px solid #ddd;
        font-size: 14px;
    }

    .form-control:focus {
        border-color: #696cff;
        box-shadow: 0 0 0 0.2rem rgba(105,108,255,.25);
    }

    .btn-login {
        width: 100%;
        background-color: #696cff;
        color: #fff;
        border-radius: 8px;
        padding: 12px;
        font-size: 16px;
        font-weight: 600;
        border: none;
        transition: background 0.2s ease;
    }

    .btn-login:hover {
        background-color: #5a5be5;
    }

    .form-check-label {
        font-size: 14px;
        color: #444;
    }

    .forgot-password {
        font-size: 14px;
        text-decoration: none;
        color: #696cff;
        margin-left: 10px;
    }

    .forgot-password:hover {
        text-decoration: underline;
    }

    .create-account {
        margin-top: 20px;
        font-size: 14px;
    }

    .create-account a {
        color: #696cff;
        font-weight: 600;
        text-decoration: none;
    }

    .create-account a:hover {
        text-decoration: underline;
    }
</style>

<div class="login-container">
    <div class="login-card">
        {{-- Logo --}}
        <!--<div class="mb-3">
            <img src="https://demos.pixinvent.com/vuexy-vuejs-admin-template/demo-1/assets/logo-2-C87RhR08.png" alt="Logo" style="height:40px;">
        </div>
        -->
        <h1>Vuelo Medical 👋</h1>
        <p>En el laberinto de la medicina, tu conocimiento es la brújula que restaura la vida.</p>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3 text-start">
                <label for="email" class="form-label">Email or Username</label>
                <input id="email" type="text"
                    class="form-control @error('email') is-invalid @enderror"
                    name="email" value="{{ old('email') }}" required autofocus
                    placeholder="Enter your email or username">

                @error('email')
                    <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <div class="mb-3 text-start">
                <label for="password" class="form-label">Password</label>
                <input id="password" type="password"
                    class="form-control @error('password') is-invalid @enderror"
                    name="password" required placeholder="••••••••">

                @error('password')
                    <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember">Remember Me</label>
                </div>
                @if (Route::has('password.request'))
                    <a class="forgot-password" href="{{ route('password.request') }}">Forgot Password?</a>
                @endif
            </div>

            <button type="submit" class="btn-login">Login</button>

            <div class="create-account">
                New on our platform? <a href="{{ route('register') }}">Create an account</a>
            </div>
        </form>
    </div>
</div>
@endsection
