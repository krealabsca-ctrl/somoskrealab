@extends('admin.layout')
@section('title', 'Mensajes')
@section('crumb', 'Formulario de contacto')

@section('content')
@if ($messages->isEmpty())
    <div class="adm-empty">
        <div class="adm-empty-art">@include('admin.partials.icon', ['name' => 'mail', 'size' => 34])</div>
        <h3>Aún no hay mensajes</h3>
        <p class="adm-muted">Cuando alguien escriba desde la web aparecerá aquí, aunque el correo falle.</p>
    </div>
@else
    <p class="adm-muted adm-mb">{{ $unread }} sin leer · se guardan 2 años y luego se borran solos.</p>
    <div class="adm-inbox">
        @foreach ($messages as $m)
            <a href="{{ route('admin.messages.show', $m) }}" @class(['adm-msg', 'unread' => ! $m->read_at])>
                <span class="adm-msg-dot"></span>
                <span class="adm-msg-from"><b>{{ $m->name }}</b><small>{{ $m->email }}</small></span>
                <span class="adm-msg-body">
                    @if ($m->service)<span class="adm-pill">{{ $m->service }}</span>@endif
                    {{ \Illuminate\Support\Str::limit($m->message, 110) }}
                </span>
                <span class="adm-msg-date">
                    {{ $m->created_at->timezone('America/Caracas')->format('d/m H:i') }}
                    @unless ($m->mail_sent)<small class="adm-warn" title="El correo no salió; el mensaje está guardado aquí">correo no enviado</small>@endunless
                </span>
            </a>
        @endforeach
    </div>
    <div class="adm-pager">{{ $messages->links('admin.partials.pager') }}</div>
@endif
@endsection
