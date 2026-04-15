@extends('layouts.app')

@section('content')
<section class="section-spacing">
    <div class="container narrow-container">
        <div class="panel">
            <span class="eyebrow">Admin access</span>
            <h1>Login to the dashboard</h1>
            <p>Use the restaurant owner account to manage dishes and view contact messages.</p>

            <form class="form-layout" action="{{ route('login.store') }}" method="POST">
                @csrf
                <div>
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}">
                    @error('email')<small class="error-text">{{ $message }}</small>@enderror
                </div>
                <div>
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password">
                    @error('password')<small class="error-text">{{ $message }}</small>@enderror
                </div>
                <label class="checkbox-row">
                    <input type="checkbox" name="remember" value="1">
                    <span>Remember me</span>
                </label>
                <button type="submit" class="button-primary">Login</button>
            </form>

            <div class="login-help">
                <strong>Demo login</strong>
                <p>Email: owner@thaiorchid.nl</p>
                <p>Password: password123</p>
            </div>
        </div>
    </div>
</section>
@endsection
