Nuevo mensaje desde el sitio web de INCUSEG

Nombre:   {!! $contact->nombre !!}
Empresa:  {!! $contact->empresa ?: '—' !!}
Email:    {!! $contact->email !!}
Teléfono: {!! $contact->telefono ?: '—' !!}
Servicio: {!! $contact->servicio_titulo !!}

Mensaje:
{!! $contact->mensaje !!}

Recibido: {!! $contact->created_at->timezone('America/Guayaquil')->format('d/m/Y H:i') !!}
