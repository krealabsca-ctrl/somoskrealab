@extends('admin.layout')
@section('title', 'Iniciar sesión')
@section('content')
<div class="adm-login">
    <div class="adm-login-glow"></div>
    <form class="adm-login-card" method="POST" action="{{ route('admin.login.store') }}">
        @csrf
        <img src="{{ asset('logo.png') }}" alt="Krealab" class="adm-login-logo">
        <h1>Panel de Krealab</h1>
        <p class="adm-muted">Acceso solo para el equipo.</p>

        @if (session('status'))
            <div class="adm-alert adm-alert-ok">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="adm-alert adm-alert-err" role="alert">{{ $errors->first() }}</div>
        @endif

        <label class="adm-field">
            <span>Correo</span>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" maxlength="160">
        </label>
        <label class="adm-field">
            <span>Contraseña</span>
            <input type="password" name="password" required autocomplete="current-password" maxlength="200">
        </label>
        <button type="submit" class="adm-btn adm-btn-primary adm-btn-block">Entrar</button>
        <p class="adm-login-foot">@include('admin.partials.icon', ['name' => 'shield', 'size' => 14]) Conexión protegida · intentos limitados</p>
    </form>
</div>
@endsection
