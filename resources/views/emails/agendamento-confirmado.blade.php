<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Confirmação de Agendamento</title>
</head>
<body style="font-family: Arial, sans-serif; background: #0d0d0d; margin: 0; padding: 24px;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width: 640px; margin: 0 auto; background: #141414; border-radius: 10px; border: 1px solid #2d3439;">
        <tr>
            <td style="padding: 0; background: #406f91; background-image: linear-gradient(135deg, #406f91, #294a65); border-radius: 10px 10px 0 0; height: 6px; line-height: 6px; font-size: 0;">&nbsp;</td>
        </tr>
        <tr>
            <td style="padding: 24px;">
                <p style="margin: 0 0 4px; color: #6a9cbe; font-size: 12px; font-weight: bold; letter-spacing: 3px; text-transform: uppercase;">JC Barbers</p>
                <h2 style="margin: 0 0 12px; color: #fafafa;">Agendamento confirmado ✅</h2>
                <p style="margin: 0 0 16px; color: #a5adb6;">
                    Olá, {{ $agendamento->cliente->nome }}! Seu horário foi agendado com sucesso na JC Barbers.
                </p>

                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse: collapse;">
                    <tr>
                        <td style="padding: 8px 0; color: #a5adb6; width: 180px; border-bottom: 1px solid #2d3439;">Serviço</td>
                        <td style="padding: 8px 0; color: #fafafa; border-bottom: 1px solid #2d3439;"><strong>{{ $agendamento->servico->nome }}</strong></td>
                    </tr>
                    <tr>
                        <td style="padding: 8px 0; color: #a5adb6; border-bottom: 1px solid #2d3439;">Data e horário</td>
                        <td style="padding: 8px 0; color: #6a9cbe; border-bottom: 1px solid #2d3439;"><strong>{{ \Carbon\Carbon::parse($agendamento->data_hora)->format('d/m/Y \à\s H:i') }}</strong></td>
                    </tr>
                    <tr>
                        <td style="padding: 8px 0; color: #a5adb6;">Telefone</td>
                        <td style="padding: 8px 0; color: #fafafa;">{{ $agendamento->cliente->telefone }}</td>
                    </tr>
                </table>

                <p style="margin: 20px 0 0; color: #a5adb6;">
                    Em caso de imprevistos, entre em contato para remarcar.
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
