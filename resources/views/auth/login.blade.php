@extends('layouts.app')

@section('title', 'Login')

@push('styles')
<style>
    html, body {
        height: 100%;
        margin: 0;
        padding: 0;
        background: linear-gradient(135deg, #1a73e8 0%, #0d47a1 100%);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        padding: 2rem;
    }

    .login-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        width: 100%;
        max-width: 420px;
        padding: 2.5rem;
    }

    .login-header {
        text-align: center;
        margin-bottom: 2rem;
    }

    .login-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
    }

    .login-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: #1a202c;
        margin: 0 0 0.3rem 0;
    }

    .login-subtitle {
        font-size: 0.9rem;
        color: #8892a0;
        margin: 0;
    }

    .form-group {
        margin-bottom: 1.3rem;
    }

    .form-label {
        display: block;
        font-weight: 600;
        color: #1a202c;
        margin-bottom: 0.6rem;
        font-size: 0.95rem;
    }

    .form-control {
        width: 100%;
        padding: 0.85rem 1rem;
        border: 1.5px solid #e0e0e0;
        border-radius: 8px;
        font-size: 1rem;
        transition: all 0.3s ease;
        box-sizing: border-box;
    }

    .form-control:focus {
        outline: none;
        border-color: #1a73e8;
        box-shadow: 0 0 0 3px rgba(26, 115, 232, 0.1);
    }

    .form-control.is-invalid {
        border-color: #ea4335;
        background: rgba(234, 67, 53, 0.02);
    }

    .form-control.is-invalid:focus {
        box-shadow: 0 0 0 3px rgba(234, 67, 53, 0.1);
    }

    .invalid-feedback {
        color: #ea4335;
        font-size: 0.8rem;
        margin-top: 0.4rem;
        display: block;
    }

    .form-check {
        display: flex;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .form-check-input {
        width: 18px;
        height: 18px;
        border: 1.5px solid #e0e0e0;
        border-radius: 4px;
        cursor: pointer;
        accent-color: #1a73e8;
    }

    .form-check-label {
        margin-left: 0.6rem;
        color: #4a5568;
        font-size: 0.95rem;
        cursor: pointer;
    }

    .login-button {
        width: 100%;
        padding: 0.95rem 1.5rem;
        background: linear-gradient(135deg, #1a73e8 0%, #0d47a1 100%);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 1rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(26, 115, 232, 0.3);
    }

    .login-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(26, 115, 232, 0.4);
    }

    .login-button:active {
        transform: translateY(0);
    }

    @media (max-width: 480px) {
        .login-card {
            padding: 1.5rem;
        }

        .login-title {
            font-size: 1.5rem;
        }

        .login-button {
            padding: 0.85rem;
        }
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="login-card">
        <div class="login-header">
            <div class="login-icon">🏪</div>
            <h1 class="login-title">POS System</h1>
            <p class="login-subtitle">Masuk ke dashboard Anda</p>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input 
                    type="email" 
                    class="form-control @error('email') is-invalid @enderror" 
                    id="email" 
                    name="email" 
                    value="{{ old('email') }}" 
                    required 
                    autofocus
                >
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input 
                    type="password" 
                    class="form-control @error('password') is-invalid @enderror" 
                    id="password" 
                    name="password" 
                    required
                >
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-check">
                <input 
                    type="checkbox" 
                    class="form-check-input" 
                    id="remember" 
                    name="remember"
                >
                <label class="form-check-label" for="remember">
                    Ingat saya
                </label>
            </div>

            <button type="submit" class="login-button">Masuk</button>
        </form>
    </div>
</div>
@endsection
