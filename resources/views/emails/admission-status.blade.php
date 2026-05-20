<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { margin: 0; padding: 0; background-color: #fdf8f0; font-family: Georgia, 'Times New Roman', serif; }
        .wrapper { max-width: 600px; margin: 0 auto; padding: 30px 20px; }
        .outer-border { border: 2px solid #c9a93a; border-radius: 20px; overflow: hidden; background: #ffffff; }
        .header { background: linear-gradient(135deg, #1e3a5f 0%, #2a5a8a 100%); padding: 50px 40px 40px; text-align: center; position: relative; }
        .header::after { content: ''; position: absolute; bottom: 0; left: 0; right: 0; height: 4px; background: linear-gradient(90deg, transparent, #c9a93a, transparent); }
        .header .crest { width: 64px; height: 64px; margin: 0 auto 16px; background: rgba(201, 169, 58, 0.15); border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid #c9a93a; }
        .header h1 { color: #ffffff; margin: 0; font-size: 20px; font-weight: 700; letter-spacing: 1px; font-family: 'Segoe UI', Arial, sans-serif; }
        .header .sub { color: #c9a93a; font-size: 12px; text-transform: uppercase; letter-spacing: 3px; margin-top: 8px; font-family: 'Segoe UI', Arial, sans-serif; }
        .body { padding: 40px 35px; }
        .greeting { font-size: 16px; color: #2d3748; margin: 0 0 16px; }
        .greeting strong { color: #1e3a5f; }
        .badge { display: inline-block; padding: 10px 32px; border-radius: 4px; font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; margin: 16px 0; font-family: 'Segoe UI', Arial, sans-serif; }
        .badge-accepted { background: #e8f5e9; color: #2e7d32; border: 1px solid #a5d6a7; }
        .badge-rejected { background: #fbe9e7; color: #bf360c; border: 1px solid #ffab91; }
        .details { background: #fafaf5; border: 1px solid #e8e0d0; border-radius: 8px; padding: 24px; margin: 24px 0; }
        .details table { width: 100%; border-collapse: collapse; }
        .details td { padding: 10px 14px; font-size: 14px; color: #4a5568; border-bottom: 1px solid #f0ebe0; font-family: 'Segoe UI', Arial, sans-serif; }
        .details tr:last-child td { border-bottom: none; }
        .details td:first-child { font-weight: 600; color: #1e3a5f; width: 110px; }
        .message-text { font-size: 15px; line-height: 1.8; color: #4a5568; margin: 24px 0; padding: 24px; background: #fdfaf5; border: 1px solid #e8e0d0; border-left: 4px solid #c9a93a; border-radius: 0 8px 8px 0; font-family: 'Segoe UI', Arial, sans-serif; }
        .btn { display: inline-block; background: #c9a93a; color: #ffffff !important; text-decoration: none; padding: 14px 36px; font-size: 14px; font-weight: 600; margin: 16px 0; font-family: 'Segoe UI', Arial, sans-serif; }
        .btn:hover { background: #b8972f; }
        .btn-sec { display: inline-block; background: transparent; color: #1e3a5f !important; text-decoration: none; padding: 14px 36px; font-size: 14px; font-weight: 600; margin: 16px 0; border: 2px solid #1e3a5f; font-family: 'Segoe UI', Arial, sans-serif; }
        .footer { background: #1e3a5f; padding: 32px 35px; text-align: center; }
        .footer p { color: #a0aec0; font-size: 13px; margin: 4px 0; font-family: 'Segoe UI', Arial, sans-serif; }
        .footer .school-name { color: #c9a93a; font-weight: 600; font-size: 15px; letter-spacing: 1px; }
        .divider { border: none; height: 1px; background: linear-gradient(90deg, transparent, #e8e0d0, transparent); margin: 24px 0; }
        .upload-section { background: #f0f7ff; border: 1px dashed #1e3a5f; border-radius: 8px; padding: 24px; margin: 24px 0; text-align: center; }
        .upload-section p { font-size: 14px; color: #2d3748; margin: 0 0 12px; font-family: 'Segoe UI', Arial, sans-serif; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="outer-border">
            <div class="header">
                <div class="crest">
                    <span style="font-size:28px;color:#c9a93a;">✦</span>
                </div>
                <h1>Solicitud de Admisión</h1>
                <div class="sub">Escuela</div>
            </div>

            <div class="body">
                <p class="greeting">Estimado(a) <strong>{{ $admission->parent_name }}</strong>,</p>
                <p style="font-size:15px;color:#4a5568;margin:0 0 4px 0;font-family:'Segoe UI',Arial,sans-serif;">
                    Por medio del presente, le comunicamos que la solicitud de admisión presentada para
                </p>
                <p style="font-size:17px;color:#1e3a5f;font-weight:600;margin:8px 0 4px;font-family:'Segoe UI',Arial,sans-serif;">
                    {{ $admission->student_name }}
                </p>
                <p style="font-size:15px;color:#4a5568;margin:0 0 4px 0;font-family:'Segoe UI',Arial,sans-serif;">
                    ha sido <strong>actualizada</strong> al siguiente estatus:
                </p>

                <div style="text-align:center;">
                    @if ($admission->status === 'accepted')
                        <div class="badge badge-accepted">A C E P T A D A</div>
                    @elseif ($admission->status === 'rejected')
                        <div class="badge badge-rejected">R E C H A Z A D A</div>
                    @elseif ($admission->status === 'in_review')
                        <div class="badge" style="background:#e3f2fd;color:#1565c0;border:1px solid #90caf9;">E N   R E V I S I Ó N</div>
                    @else
                        <div class="badge" style="background:#fff3e0;color:#e65100;border:1px solid #ffcc80;">P E N D I E N T E</div>
                    @endif
                </div>

                <div class="details">
                    <table>
                        <tr><td>Estudiante</td><td>{{ $admission->student_name }}</td></tr>
                        <tr><td>Nivel</td><td>{{ $admission->level }}</td></tr>
                        <tr><td>Edad</td><td>{{ $admission->student_age }} años</td></tr>
                        <tr><td>Padre/Tutor</td><td>{{ $admission->parent_name }}</td></tr>
                    </table>
                </div>

                @if ($admission->status === 'in_review')
                    <div class="message-text">
                        Su solicitud de admisión para <strong>{{ $admission->student_name }}</strong> ha pasado a la fase de <strong>revisión</strong>. Nuestro equipo está evaluando la documentación y los detalles proporcionados.<br><br>
                        Le notificaremos tan pronto como tengamos una resolución. Agradecemos su paciencia y confianza en nuestra institución.
                    </div>
                @elseif ($admission->status === 'accepted')
                    <div class="message-text">
                        <strong>¡Felicidades!</strong> Nos complace informarle que la solicitud de <strong>{{ $admission->student_name }}</strong> ha sido <strong>aceptada</strong> para formar parte de nuestra comunidad educativa.<br><br>
                        Para continuar con el proceso de inscripción, le solicitamos amablemente subir los documentos requeridos a través del siguiente enlace. Esto nos permitirá integrar formalmente el expediente de {{ $admission->student_name }}.
                    </div>

                    <div class="upload-section">
                        <p><strong>📄 Documentos pendientes</strong></p>
                        <p style="font-size:13px;color:#4a5568;">Acta de nacimiento, CURP, comprobante de domicilio, cartilla de vacunación, fotografía infantil e identificación del tutor.</p>
                        <a href="{{ url('/admisiones/documentos/' . $admission->access_token) }}" class="btn">Subir documentos</a>
                    </div>
                @elseif ($admission->status === 'rejected')
                    <div class="message-text">
                        Agradecemos el interés mostrado hacia nuestra institución. Lamentablemente en esta ocasión no podemos ofrecer un lugar para <strong>{{ $admission->student_name }}</strong>.<br><br>
                        Le invitamos a participar en futuros procesos de admisión. Valoramos profundamente la confianza depositada en nuestra propuesta educativa.
                    </div>
                @endif

                <hr class="divider">

                <p style="font-size:14px;color:#718096;margin:0;font-family:'Segoe UI',Arial,sans-serif;">
                    Si tiene alguna duda o requiere información adicional, no dude en responder a este correo. Estaremos encantados de atenderle.
                </p>

                <div style="text-align:center;margin-top:20px;">
                    <a href="{{ url('/') }}" class="btn-sec">Visitar nuestro sitio</a>
                </div>
            </div>

            <div class="footer">
                <p class="school-name">E S C U E L A</p>
                <p>Educación de calidad para el futuro</p>
                <p style="margin-top:16px;font-size:11px;color:#4a6a8a;">
                    Este correo fue enviado automáticamente, por favor no responda directamente a este mensaje.
                </p>
            </div>
        </div>
    </div>
</body>
</html>