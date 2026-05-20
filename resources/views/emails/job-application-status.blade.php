<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { margin: 0; padding: 0; background-color: #f4f7fa; font-family: 'Segoe UI', Arial, sans-serif; }
        .wrapper { max-width: 600px; margin: 0 auto; padding: 30px 20px; }
        .header { background: #1e5a96; padding: 40px 30px; text-align: center; }
        .header h1 { color: #ffffff; margin: 0; font-size: 22px; font-weight: 700; letter-spacing: -0.5px; }
        .header .sub { color: #f26522; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 2px; margin-top: 6px; }
        .header .line { width: 60px; height: 3px; background: #f26522; margin: 12px auto 0; border-radius: 2px; }
        .body { background: #ffffff; padding: 35px 30px; border-radius: 0 0 16px 16px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); }
        .greeting { font-size: 16px; color: #1a202c; margin: 0 0 12px; }
        .greeting strong { color: #1e5a96; }
        .highlight { background: #f0f7ff; padding: 20px 24px; border-radius: 12px; margin: 16px 0; border-left: 4px solid #1e5a96; }
        .highlight p { margin: 0; font-size: 15px; color: #2d3748; }
        .badge { display: inline-block; padding: 8px 28px; border-radius: 50px; font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin: 16px 0; }
        .badge-reviewed { background: #e3f2fd; color: #1565c0; }
        .badge-contacted { background: #e8f5e9; color: #2e7d32; }
        .badge-rejected { background: #fbe9e7; color: #d84315; }
        .stats { display: flex; gap: 16px; margin: 20px 0; }
        .stat { flex: 1; background: #f8fafc; border-radius: 10px; padding: 16px; text-align: center; }
        .stat-label { font-size: 11px; color: #718096; text-transform: uppercase; letter-spacing: 0.5px; }
        .stat-value { font-size: 15px; color: #1a202c; font-weight: 600; margin-top: 4px; }
        .message-box { font-size: 15px; line-height: 1.7; color: #4a5568; margin: 20px 0; padding: 20px; background: #f8fafc; border-radius: 12px; }
        .btn { display: inline-block; background: #1e5a96; color: #ffffff !important; text-decoration: none; padding: 14px 32px; border-radius: 50px; font-size: 14px; font-weight: 600; margin: 8px 0; }
        .btn:hover { background: #163d6a; }
        .btn-outline { display: inline-block; background: transparent; color: #1e5a96 !important; text-decoration: none; padding: 12px 28px; border-radius: 50px; font-size: 14px; font-weight: 600; border: 2px solid #1e5a96; margin: 8px 0; }
        .footer { background: #1a202c; padding: 28px 30px; text-align: center; border-radius: 16px 16px 0 0; margin-top: 4px; }
        .footer p { color: #a0aec0; font-size: 13px; margin: 4px 0; }
        .footer .school-name { color: #f26522; font-weight: 600; }
        .divider { border: none; height: 1px; background: #e2e8f0; margin: 24px 0; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="header" style="border-radius:16px 16px 0 0;">
            <h1>Postulación Laboral</h1>
            <div class="sub">Escuela</div>
            <div class="line"></div>
        </div>

        <div class="body">
            <p class="greeting">Hola <strong>{{ $application->name }}</strong>,</p>

            <div class="highlight">
                <p>El estado de tu postulación para <strong style="color:#1e5a96;">{{ $application->jobPosting->title }}</strong> ha sido actualizado.</p>
            </div>

            <div style="text-align:center;">
                @if ($application->status === 'reviewed')
                    <div class="badge badge-reviewed">🔍 Revisado</div>
                @elseif ($application->status === 'interview')
                    <div class="badge" style="background:#fff3e0;color:#e65100;border:1px solid #ffcc80;">📅 Entrevista</div>
                @elseif ($application->status === 'hired')
                    <div class="badge badge-contacted">✔ Contratado</div>
                @elseif ($application->status === 'rejected')
                    <div class="badge badge-rejected">✖ Rechazado</div>
                @else
                    <div class="badge" style="background:#fff3e0;color:#e65100;">⏳ Pendiente</div>
                @endif
            </div>

            <div class="stats">
                <div class="stat">
                    <div class="stat-label">Vacante</div>
                    <div class="stat-value">{{ $application->jobPosting->title }}</div>
                </div>
                <div class="stat">
                    <div class="stat-label">Postulante</div>
                    <div class="stat-value">{{ $application->name }}</div>
                </div>
                <div class="stat">
                    <div class="stat-label">Fecha</div>
                    <div class="stat-value">{{ $application->created_at->format('d/m/Y') }}</div>
                </div>
            </div>

            <div class="message-box">
                @if ($application->status === 'reviewed')
                    Tu postulación ha sido <strong>revisada</strong> por nuestro equipo de selección. Estamos evaluando tu perfil y te mantendremos informado sobre los siguientes pasos.
                @elseif ($application->status === 'interview')
                    ¡Buenas noticias! Tu perfil ha avanzado a la siguiente etapa. Nos gustaría <strong>entrevistarte</strong> para conocerte mejor y profundizar en tu experiencia.<br><br>
                    Pronto nos pondremos en contacto contigo para coordinar la fecha y hora de la entrevista.
                @elseif ($application->status === 'hired')
                    <strong>¡Felicidades!</strong> Nos complace informarte que has sido <strong>seleccionado</strong> para formar parte de nuestro equipo en la posición de <strong>{{ $application->jobPosting->title }}</strong>.<br><br>
                    Te contactaremos para coordinar los detalles de tu incorporación. ¡Bienvenido!
                @elseif ($application->status === 'rejected')
                    Agradecemos tu interés en formar parte de nuestro equipo. Lamentablemente en esta ocasión tu perfil no ha sido seleccionado para continuar en el proceso.<br><br>
                    Te invitamos a postular en futuras vacantes. Valoramos el tiempo que dedicaste a tu postulación.
                @endif
            </div>

            @if (in_array($application->status, ['reviewed']))
            <div style="background:#f0f7ff;border:1px dashed #1e5a96;border-radius:12px;padding:24px;margin:20px 0;text-align:center;">
                <p style="font-size:14px;color:#2d3748;margin:0 0 12px;font-weight:600;">📄 Sube tus documentos</p>
                <p style="font-size:13px;color:#4a5568;margin:0 0 16px;">Identificación oficial, comprobante de domicilio, CURP, acta de nacimiento, comprobante de estudios y cartas de recomendación.</p>
                <a href="{{ url('/bolsa-trabajo/documentos/' . $application->access_token) }}" class="btn">Subir documentos</a>
            </div>
            @endif

            <hr class="divider">

            <p style="font-size:14px;color:#718096;margin:0;">¿Tienes alguna duda? Responde a este correo y te atenderemos a la brevedad.</p>

            <div style="text-align:center;margin-top:16px;">
                <a href="{{ url('/bolsa-trabajo') }}" class="btn-outline">Ver más vacantes</a>
            </div>
        </div>

        <div class="footer">
            <p class="school-name">Escuela</p>
            <p>Educación de calidad para el futuro</p>
            <p style="margin-top:12px;font-size:11px;color:#4a5568;">
                Este correo fue enviado automáticamente, por favor no respondas directamente a este mensaje.
            </p>
        </div>
    </div>
</body>
</html>