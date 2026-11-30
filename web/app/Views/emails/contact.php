<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>Nuevo mensaje de contacto | Eventik</title></head>
<body style="margin:0;background:#f6f2ff;color:#11113d;font-family:Arial,Helvetica,sans-serif;line-height:1.45">
<div style="max-width:760px;margin:0 auto;padding:28px 18px 42px;background:linear-gradient(180deg,#f0eaff 0,#fff 38%,#faf8ff 100%)">
    <header style="text-align:center;padding:4px 0 44px">
        <div style="display:inline-flex;align-items:center;gap:12px;color:#11113d;font-size:34px;font-weight:800;letter-spacing:-1.5px">
            <span style="display:inline-grid;place-items:center;width:44px;height:44px;border-radius:12px;background:#5e20e8;color:#fff;font-size:25px">✦</span>Eventik
        </div>
    </header>
    <main>
        <section style="text-align:center;padding:0 14px 32px">
            <div style="display:inline-grid;place-items:center;width:66px;height:66px;margin-bottom:18px;border-radius:50%;background:#e7ddff;color:#5e20e8;font-size:31px">✉</div>
            <h1 style="margin:0;color:#11113d;font-size:38px;letter-spacing:-1.4px">Nuevo mensaje de contacto</h1>
            <p style="margin:14px auto 0;max-width:600px;color:#514b85;font-size:19px">Alguien ha contactado con el equipo de Eventik desde la web.</p>
        </section>
        <section style="padding:24px 28px;border-radius:20px;background:#eee8ff">
            <h2 style="margin:0 0 18px;font-size:22px"><span style="display:inline-grid;place-items:center;width:28px;height:28px;margin-right:10px;border-radius:50%;background:#5e20e8;color:#fff;font-size:17px">✓</span>Datos del contacto</h2>
            <table role="presentation" style="width:100%;border-collapse:collapse;font-size:17px">
                <tr><td style="padding:8px 0;color:#625b91">Nombre</td><td style="padding:8px 0;text-align:right;font-weight:700"><?= esc($senderName) ?></td></tr>
                <tr><td style="padding:8px 0;color:#625b91">Correo</td><td style="padding:8px 0;text-align:right;font-weight:700"><a href="mailto:<?= esc($senderEmail, 'attr') ?>" style="color:#5e20e8;text-decoration:none"><?= esc($senderEmail) ?></a></td></tr>
                <tr><td style="padding:8px 0;color:#625b91">Asunto</td><td style="padding:8px 0;text-align:right;font-weight:700"><?= esc($subject) ?></td></tr>
            </table>
        </section>
        <section style="margin-top:22px;padding:24px 28px;border:1px solid #d9cafd;border-radius:20px;background:#fff">
            <h2 style="margin:0 0 14px;font-size:22px">Mensaje</h2>
            <p style="margin:0;color:#3e386b;font-size:17px;white-space:pre-wrap"><?= esc($message) ?></p>
        </section>
        <p style="margin:28px 0 0;text-align:center;color:#625b91;font-size:15px">Puedes responder directamente a este correo para contactar con <?= esc($senderName) ?>.</p>
        <hr style="margin:30px 0 22px;border:0;border-top:1px solid #d9cff1">
        <p style="margin:0;text-align:center;color:#625b91;font-size:15px">Eventik · Vive los mejores eventos</p>
    </main>
</div>
</body>
</html>
