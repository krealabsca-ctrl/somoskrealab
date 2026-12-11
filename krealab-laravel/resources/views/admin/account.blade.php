@extends('admin.layout')
@section('title', 'Seguridad')
@section('crumb', 'Ajustes')

@section('content')
<div class="adm-narrow">
    <form class="adm-card" method="POST" action="{{ route('admin.account.update') }}">
        @csrf @method('PUT')
        <h2>Cambiar contraseña</h2>
        <p class="adm-muted adm-mb">Mínimo 12 caracteres, con mayúsculas, minúsculas y números. Al cambiarla se cierran las demás sesiones abiertas.</p>
        <label class="adm-field"><span>Contraseña actual</span>
            <input type="password" name="current_password" required autocomplete="current-password">
            @error('current_password')<em class="adm-err">{{ $message }}</em>@enderror
        </label>
        <label class="adm-field"><span>Nueva contraseña</span>
            <input type="password" name="password" required minlength="12" autocomplete="new-password">
            @error('password')<em class="adm-err">{{ $message }}</em>@enderror
        </label>
        <label class="adm-field"><span>Repite la nueva contraseña</span>
            <input type="password" name="password_confirmation" required minlength="12" autocomplete="new-password">
        </label>
        <button class="adm-btn adm-btn-primary">Actualizar contraseña</button>
    </form>

    <div class="adm-card">
        <h2>Último acceso</h2>
        <p class="adm-muted">{{ auth()->user()->last_login_at?->timezone('America/Caracas')->format('d/m/Y H:i') ?? '—' }}</p>
    </div>
</div>
@endsection
