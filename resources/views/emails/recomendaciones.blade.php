<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recomendaciones Urbix</title>
</head>
<body style="font-family: Arial, sans-serif; color: #0A192F; background: #F8FAFC; padding: 24px;">
    <div style="max-width: 600px; margin: 0 auto; background: #FFFFFF; border-radius: 16px; padding: 24px; border: 1px solid #BAE6FD;">
        <h2 style="margin-top: 0; color: #1D4ED8;">Hola {{ $cliente->nombreCompleto() }},</h2>
        <p style="font-size: 14px; line-height: 1.5;">
            Según tus búsquedas y propiedades consultadas en <strong>Urbix</strong>, seleccionamos estas opciones disponibles para ti:
        </p>
        @foreach ($properties as $prop)
            <div style="padding: 12px; margin-bottom: 12px; background: #F8FAFC; border: 1px solid #BAE6FD; border-radius: 10px;">
                <strong style="font-size: 15px;">{{ $prop->titulo }}</strong><br>
                <span style="font-size: 13px; color: #0F294A;">{{ $prop->tipo_inmueble }} &bull; {{ $prop->ciudad }} &bull; {{ $prop->direccion }}</span><br>
                <strong style="font-size: 14px; color: #1D4ED8;">{{ $prop->formattedPrice() }}</strong>
            </div>
        @endforeach
        <p style="font-size: 12px; color: #64748B;">Ingresa a tu portal en Urbix para agendar una visita o chatear con nuestro asesor.</p>
    </div>
</body>
</html>
