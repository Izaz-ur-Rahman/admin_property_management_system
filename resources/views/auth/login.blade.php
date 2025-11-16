@extends('layouts.app')

@section('body')
<style>
    body {
        height: 100vh;
        margin: 0;
        background: linear-gradient(135deg, #0a1c3f, #0f2d65, #163b8a);
        display: flex;
        justify-content: center;
        align-items: center;
        font-family: 'Segoe UI', sans-serif;
        color: #fff;
    }

    .login-card {
        width: 420px;
        padding: 40px 35px;
        border-radius: 18px;
        background: rgba(255, 255, 255, 0.10);
        backdrop-filter: blur(14px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0px 10px 45px rgba(0,0,0,0.35);
        color: #fff;
        animation: fadeIn 0.6s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .login-title {
        font-weight: 800;
        text-align: center;
        font-size: 2rem;
        margin-bottom: 10px;
        color: #ffffff;
        letter-spacing: 0.5px;
    }

    .login-subtext {
        font-size: 0.95rem;
        color: rgba(255,255,255,0.75);
        text-align: center;
        margin-bottom: 25px;
    }

    .form-label {
        font-weight: 600;
        color: #e6e6e6;
    }

    .form-control {
        background: rgba(255,255,255,0.18);
        border: 1px solid rgba(255,255,255,0.25);
        color: white;
        height: 48px;
        border-radius: 10px;
    }
    .form-control::placeholder {
        color: rgba(255, 255, 255, 0.7);
    }

    .form-control:focus {
        background: rgba(255,255,255,0.25);
        color: #fff;
        border-color: #9ecbff;
        box-shadow: 0 0 0 0.15rem rgba(158, 203, 255, 0.4);
    }

    .btn-login {
        background: #0d5adb;
        border: none;
        padding: 12px;
        font-weight: 600;
        border-radius: 12px;
        width: 100%;
        transition: 0.3s;
        font-size: 1.05rem;
    }
    .btn-login:hover {
        background: #0a4cb8;
        transform: translateY(-2px);
        box-shadow: 0px 5px 18px rgba(0, 102, 255, 0.35);
    }

    .footer-text {
        color: #cfd9ff;
        text-align: center;
        margin-top: 18px;
        font-size: 0.9rem;
        line-height: 1.4;
    }

    .alert {
        border-radius: 8px;
    }
</style>

<div class="login-card">

    <h2 class="login-title">Admin Login</h2>
    <p class="login-subtext">Sign in to access your dashboard</p>

    @if(session('error'))
        <div class="alert alert-danger py-2">{{ session('error') }}</div>
    @endif

    @if(session('success'))
        <div class="alert alert-success py-2">{{ session('success') }}</div>
    @endif

    <form method="post" action="{{ route('login.post') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" 
                   name="email" 
                   class="form-control"
                   placeholder="Enter your email"
                   value="{{ old('email') }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" 
                   name="password"
                   class="form-control"
                   placeholder="Enter password"
                   required>
        </div>

        <button class="btn btn-login mt-3 text-white">Login</button>
    </form>

   
</div>

@endsection
