@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <h2 class="judul-form">Login</h2>

    <form class="form-data" method="POST" action="{{ route('login.proses') }}">
        @csrf

        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email"
                value="{{ old('email') }}" required autofocus>
            @error('email')
                <div class="pesan-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            @error('password')
                <div class="pesan-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group ingat">
            <label>
                <input type="checkbox" name="remember"> Ingat saya
            </label>
        </div>

        <button type="submit">Login</button>
    </form>
@endsection
