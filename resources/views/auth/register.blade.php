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
        .btn-[#4f46e5] {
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
        .btn-[#4f46e5]:hover {
            background-color: #4338ca !important;
        }
        /* Tambahan style penanganan error Laravel jika ada */
        .error-message {
            color: #ef4444;
            font-size: 0.825rem;
            margin-top: 0.375rem;
            display: block;
        }
    </style>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="form-group">
            <label for="name">Nama Lengkap</label>
            <input id="name" type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Masukkan nama lengkap anda...">
            @if($errors->has('name'))
                <span class="error-message">{{ $errors->first('name') }}</span>
            @endif
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" required autocomplete="username" placeholder="Masukkan email anda...">
            @if($errors->has('email'))
                <span class="error-message">{{ $errors->first('email') }}</span>
            @endif
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" class="form-control" required autocomplete="new-password" placeholder="Buat password baru...">
            @if($errors->has('password'))
                <span class="error-message">{{ $errors->first('password') }}</span>
            @endif
        </div>

        <div class="form-group">
            <label for="password_confirmation">Konfirmasi Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required autocomplete="new-password" placeholder="Ulangi password anda...">
            @if($errors->has('password_confirmation'))
                <span class="error-message">{{ $errors->first('password_confirmation') }}</span>
            @endif
        </div>

        <div class="form-footer">
            <div class="form-links">
                <a href="{{ route('login') }}">
                    Sudah punya akun? Masuk di sini
                </a>
            </div>

            <button type="submit" class="btn-[#4f46e5]">
                Daftar Akun Baru
            </button>
        </div>
    </form>
</x-guest-layout>