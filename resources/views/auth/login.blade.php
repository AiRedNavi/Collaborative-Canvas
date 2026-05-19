<x-guest-layout>
    <style>
        .form-group {
            margin-bottom: 1.25rem;
            text-align: left;
        }
        .form-group label {
            display: block;
            font-size: 0.875rem;
            font-weight: 500;
            color: #d4d4d8;
            margin-bottom: 0.375rem;
        }
        .form-control {
            width: 100%;
            padding: 0.625rem 0.875rem;
            background-color: #27272a !important;
            border: 1px solid #3f3f46;
            border-radius: 0.5rem;
            color: #ffffff !important;
            font-size: 0.95rem;
            box-sizing: border-box;
            transition: border-color 0.2s;
        }
        .form-control:focus {
            outline: none;
            border-color: #6366f1;
        }
        .remember-me-container {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 1rem;
            margin-bottom: 1rem;
            cursor: pointer;
        }
        .remember-me-container input {
            accent-color: #6366f1;
            cursor: pointer;
        }
        .remember-me-container span {
            font-size: 0.875rem;
            color: #a1a1aa;
        }
        .form-footer {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            margin-top: 1.25rem;
            border-top: 1px solid #27272a;
            padding-top: 1.25rem;
        }
        .form-links {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .form-links a {
            color: #a1a1aa;
            font-size: 0.85rem;
            text-decoration: none;
            transition: color 0.2s;
        }
        .form-links a:hover {
            color: #ffffff;
            text-decoration: underline;
        }
        .btn-login {
            width: 100%;
            background-color: #4f46e5 !important;
            color: #ffffff !important;
            padding: 0.65rem;
            border: none;
            border-radius: 0.5rem;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        .btn-login:hover {
            background-color: #4338ca !important;
        }
    </style>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="Masukkan email anda...">
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" class="form-control" required autocomplete="current-password" placeholder="Masukkan password anda...">
        </div>

        <label for="remember_me" class="remember-me-container">
            <input id="remember_me" type="checkbox" name="remember">
            <span>Ingat Saya</span>
        </label>

        <div class="form-footer">
            <div class="form-links">
                <a href="{{ route('register') }}">
                    Belum punya akun?
                </a>
            </div>

            <button type="submit" class="btn-login">
                Masuk ke Akun
            </button>
        </div>
    </form>
</x-guest-layout>