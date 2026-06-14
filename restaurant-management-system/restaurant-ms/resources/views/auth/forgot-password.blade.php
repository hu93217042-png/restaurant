@extends('layouts.auth')
@section('title', 'Forgot Password')
@section('content')
<div class="auth-header">
    <div class="brand-logo">🔐</div>
    <h1>Forgot Password</h1>
    <p>Enter your email to reset your password</p>
</div>
<div class="auth-body">
    @if(session('status'))
        <div class="alert alert-success mb-3"><i class="bi bi-check-circle me-2"></i>{{ session('status') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger mb-3">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
    @endif
    <form action="{{ route('password.email') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="form-label">Email Address</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="your@email.com" required autofocus>
            </div>
        </div>
        <button type="submit" class="btn-auth"><i class="bi bi-send me-2"></i>Send Reset Link</button>
    </form>
</div>
<div class="auth-footer"><a href="{{ route('login') }}"><i class="bi bi-arrow-left me-1"></i>Back to Login</a></div>
@endsection
