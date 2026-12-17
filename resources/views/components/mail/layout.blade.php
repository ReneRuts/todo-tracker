@props(['title'])
<!DOCTYPE html>
<html lang="nl">
<body style="margin:0;background:#d3e7f4;font-family:'Segoe UI',Helvetica,sans-serif;color:#14233b;">
    <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
        <tr>
            <td align="center" style="padding:24px 12px;">
                <table width="600" cellpadding="0" cellspacing="0" role="presentation" style="max-width:600px;width:100%;background:#fdfeff;border:3px solid #14233b;">
                    <tr>
                        <td style="padding:24px;">
                            <p style="margin:0 0 14px;"><span style="display:inline-block;background:#ffc72c;border:3px solid #14233b;padding:2px 12px;font-size:20px;font-weight:bold;">{{ config('app.name') }}</span></p>
                            <h1 style="margin:0 0 16px;font-size:24px;">{{ $title }}</h1>

                            {{ $slot }}

                            <p style="margin:28px 0 0;font-size:12px;color:#55657f;">
                                <a href="{{ route('tasks.index') }}" style="color:#2f6be8;">Open je taken</a>
                                &middot;
                                <a href="{{ route('settings.edit') }}" style="color:#2f6be8;">Meldingen aanpassen</a>
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
