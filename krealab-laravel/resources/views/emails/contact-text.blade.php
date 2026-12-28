{{-- Versión en solo texto: sin escapar, porque aquí no hay HTML (si no, "&" sale como "&amp;"). --}}
Nuevo mensaje desde somoskrealab.com

Nombre:   {!! $contact->name !!}
Correo:   {!! $contact->email !!}
Servicio: {!! $contact->service ?: '—' !!}
Idioma:   {!! strtoupper($contact->locale) !!}
Fecha:    {!! $contact->created_at->timezone('America/Caracas')->format('d/m/Y H:i') !!}

----------------------------------------
{!! $contact->message !!}
----------------------------------------

Responde directamente a este correo para contestarle a {!! $contact->name !!}.
