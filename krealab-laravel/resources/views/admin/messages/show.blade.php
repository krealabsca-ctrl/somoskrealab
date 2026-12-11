@extends('admin.layout')
@section('title', $message->name)
@section('crumb')
    <a href="{{ route('admin.messages.index') }}">@include('admin.partials.icon', ['name' => 'back', 'size' => 14]) Mensajes</a>
@endsection
@section('actions')
    <a class="adm-btn adm-btn-primary" href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: tu proyecto con Krealab') }}">
        @include('admin.partials.icon', ['name' => 'reply']) Responder
    </a>
@endsection

@section('content')
<article class="adm-card adm-message">
    <dl class="adm-meta">
        <div><dt>Correo</dt><dd>{{ $message->email }}</dd></div>
        <div><dt>Servicio</dt><dd>{{ $message->service ?: '—' }}</dd></div>
        <div><dt>Idioma</dt><dd>{{ strtoupper($message->locale) }}</dd></div>
        <div><dt>Recibido</dt><dd>{{ $message->created_at->timezone('America/Caracas')->format('d/m/Y H:i') }}</dd></div>
        <div><dt>Correo enviado</dt><dd>{{ $message->mail_sent ? 'Sí' : 'No (revisa la configuración SMTP)' }}</dd></div>
    </dl>
    <div class="adm-message-body">{{ $message->message }}</div>
</article>

<form method="POST" action="{{ route('admin.messages.destroy', $message) }}" class="adm-danger-zone"
      data-confirm="¿Eliminar este mensaje?" data-confirm-text="No se puede deshacer.">
    @csrf @method('DELETE')
    <div><b>Eliminar mensaje</b><p class="adm-muted">Se borra de la base de datos.</p></div>
    <button class="adm-btn adm-btn-danger">@include('admin.partials.icon', ['name' => 'trash', 'size' => 16]) Eliminar</button>
</form>
@endsection
