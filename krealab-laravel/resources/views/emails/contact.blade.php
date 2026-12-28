@php $date = $contact->created_at->timezone('America/Caracas'); @endphp
<!DOCTYPE html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Nuevo proyecto — {{ $contact->name }}</title>
<style>@media (max-width:620px){.px{padding-left:24px!important;padding-right:24px!important}.h1{font-size:25px!important}.wrap{padding:0!important}.card{border-radius:0!important}.lbl,.val{display:block!important;width:auto!important}.lbl{padding:14px 0 0!important}.val{padding:2px 0 14px!important;border:0!important}.btn{display:block!important;text-align:center}}</style></head>
<body style="margin:0;padding:0;background:#e9eff5;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#e9eff5;"><tr><td class="wrap" align="center" style="padding:36px 16px;">
<table role="presentation" class="card" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border-radius:14px;overflow:hidden;font-family:Helvetica,Arial,sans-serif;color:#12263a;">
<tr><td class="px" bgcolor="#071426" style="background:#071426;padding:26px 40px;"><img src="{{ $message->embed(resource_path('images/logo-correo.png')) }}" width="118" alt="Krealab" style="display:block;border:0;"></td></tr>
<tr><td bgcolor="#36d0f6" style="background:#36d0f6;height:4px;font-size:0;line-height:0;">&nbsp;</td></tr>
<tr><td class="px" style="padding:38px 40px 6px;">
<h1 class="h1" style="margin:0 0 12px;font-size:29px;line-height:1.25;font-weight:bold;color:#071426;">{{ $contact->name }} quiere empezar un proyecto</h1>
<p style="margin:0;font-size:16px;line-height:1.6;color:#4b6075;">Escribió desde el formulario de somoskrealab.com el {{ $date->format('d/m/Y') }} a las {{ $date->format('g:i') }} {{ $date->hour < 12 ? 'a' : 'p' }}.&nbsp;m.</p></td></tr>
<tr><td class="px" style="padding:26px 40px 0;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr><td bgcolor="#f1f7fb" style="background:#f1f7fb;border-radius:10px;padding:22px 24px;font-size:17px;line-height:1.65;color:#12263a;word-break:break-word;">{!! nl2br(e($contact->message)) !!}</td></tr></table></td></tr>
<tr><td class="px" style="padding:28px 40px 4px;"><a class="btn" href="mailto:{{ $contact->email }}?subject={{ rawurlencode('Re: Tu proyecto con Krealab') }}" style="display:inline-block;background:#0f6fae;color:#ffffff;font-size:16px;font-weight:bold;text-decoration:none;padding:15px 30px;border-radius:8px;">Responder a {{ \Illuminate\Support\Str::before($contact->name, ' ') }}</a></td></tr>
<tr><td class="px" style="padding:24px 40px 34px;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:15px;line-height:1.5;">
<tr><td class="lbl" width="110" style="padding:14px 0;border-top:1px solid #dfe8f0;color:#5a6f84;">Correo</td><td class="val" style="padding:14px 0;border-top:1px solid #dfe8f0;"><a href="mailto:{{ $contact->email }}" style="color:#0f6fae;text-decoration:none;">{{ $contact->email }}</a></td></tr>
<tr><td class="lbl" style="padding:14px 0;border-top:1px solid #dfe8f0;color:#5a6f84;">Servicio</td><td class="val" style="padding:14px 0;border-top:1px solid #dfe8f0;">{{ $contact->service ?: 'Sin especificar' }}</td></tr>
<tr><td class="lbl" style="padding:14px 0;border-top:1px solid #dfe8f0;color:#5a6f84;">Idioma</td><td class="val" style="padding:14px 0;border-top:1px solid #dfe8f0;">{{ ['es' => 'Español', 'en' => 'Inglés', 'pt' => 'Portugués'][$contact->locale] ?? strtoupper($contact->locale) }}</td></tr>
</table></td></tr>
<tr><td class="px" bgcolor="#f6f9fc" style="background:#f6f9fc;padding:22px 40px;font-size:13px;line-height:1.6;color:#5a6f84;">También está guardado en <a href="{{ route('admin.messages.show', $contact) }}" style="color:#0f6fae;">tu panel de mensajes</a>.</td></tr>
</table></td></tr></table></body></html>
