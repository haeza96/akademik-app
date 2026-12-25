@extends('layouts.app')

@section('title', 'Login')

@section('content')
<section class="panel">
    <h1>Masuk Akademik App</h1>
    <form action="{{ route('login.attempt') }}" method="POST">
        @csrf
        <div style="display: grid; gap: 12px;">
            <label>Email
                <input type="email" name="email" value="{{ old('email', 'admin@akademik.test') }}" required autofocus>
                @error('email')
                    <small class="error">{{ $message }}</small>
                @enderror
            </label>
            <label>Password
                <input type="password" name="password" required>
                @error('password')
                    <small class="error">{{ $message }}</small>
                @enderror
            </label>
            <button type="submit">Masuk</button>
        </div>
    </form>
    <p style="font-size: 0.85rem; color: #64748b; margin-bottom: 0;">
        Akun demo: <code>admin@akademik.test</code> atau <code>user@akademik.test</code> (password: <code>password</code>)
    </p>
</section>
@endsection
