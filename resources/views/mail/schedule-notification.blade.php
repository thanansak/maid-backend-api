<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แจ้งเตือนนัดหมาย</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f0f4f8; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color: #f0f4f8; padding: 40px 20px;">
        <tr>
            <td align="center">
                <table role="presentation" width="560" cellspacing="0" cellpadding="0" style="background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0, 0, 0, 0.06);">

                    {{-- ── Header ── --}}
                    <tr>
                        <td style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); padding: 32px 40px; text-align: center;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                                <tr>
                                    <td align="center">
                                        <div style="width: 48px; height: 48px; background-color: rgba(255,255,255,0.2); border-radius: 12px; display: inline-block; line-height: 48px; font-size: 24px;">
                                            📅
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="center" style="padding-top: 16px;">
                                        <h1 style="margin: 0; color: #ffffff; font-size: 22px; font-weight: 600; letter-spacing: -0.3px;">
                                            แจ้งเตือนนัดหมาย
                                        </h1>
                                        <p style="margin: 6px 0 0; color: rgba(255,255,255,0.85); font-size: 14px;">
                                            คุณมีนัดหมายที่ต้องดำเนินการ
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- ── Content ── --}}
                    <tr>
                        <td style="padding: 32px 40px;">

                            {{-- Card: ชื่อนัด --}}
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin-bottom: 16px;">
                                <tr>
                                    <td style="background-color: #f8fafc; border-radius: 12px; padding: 20px 24px;">
                                        <p style="margin: 0 0 4px; font-size: 12px; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">
                                            ชื่อนัดหมาย
                                        </p>
                                        <p style="margin: 0; font-size: 18px; color: #1e293b; font-weight: 600;">
                                            {{ $schedule->title }}
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            {{-- Card: วันที่ + เวลา --}}
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin-bottom: 16px;">
                                <tr>
                                    <td width="50%" style="padding-right: 8px;">
                                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                                            <tr>
                                                <td style="background-color: #f8fafc; border-radius: 12px; padding: 20px 24px;">
                                                    <p style="margin: 0 0 4px; font-size: 12px; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">
                                                        📆 วันที่
                                                    </p>
                                                    <p style="margin: 0; font-size: 16px; color: #1e293b; font-weight: 500;">
                                                        {{ \Carbon\Carbon::parse($schedule->date)->locale('th')->translatedFormat('j F Y') }}
                                                    </p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td width="50%" style="padding-left: 8px;">
                                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                                            <tr>
                                                <td style="background-color: #f8fafc; border-radius: 12px; padding: 20px 24px;">
                                                    <p style="margin: 0 0 4px; font-size: 12px; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">
                                                        🕐 เวลา
                                                    </p>
                                                    <p style="margin: 0; font-size: 16px; color: #1e293b; font-weight: 500;">
                                                        {{ \Carbon\Carbon::parse($schedule->date)->format('H:i') }} น.
                                                    </p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            {{-- Card: หมายเหตุ (ถ้ามี) --}}
                            @if($schedule->note)
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin-bottom: 16px;">
                                <tr>
                                    <td style="background-color: #fffbeb; border-left: 4px solid #f59e0b; border-radius: 0 12px 12px 0; padding: 20px 24px;">
                                        <p style="margin: 0 0 4px; font-size: 12px; color: #92400e; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">
                                            📝 หมายเหตุ
                                        </p>
                                        <p style="margin: 0; font-size: 14px; color: #78350f; line-height: 1.6;">
                                            {{ $schedule->note }}
                                        </p>
                                    </td>
                                </tr>
                            </table>
                            @endif

                        </td>
                    </tr>

                    {{-- ── Divider ── --}}
                    <tr>
                        <td style="padding: 0 40px;">
                            <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 0;">
                        </td>
                    </tr>

                    {{-- ── Footer ── --}}
                    <tr>
                        <td style="padding: 24px 40px 32px; text-align: center;">
                            <p style="margin: 0 0 4px; font-size: 13px; color: #94a3b8;">
                                ส่งโดย <span style="color: #64748b; font-weight: 500;">{{ $siteTitle }}</span>
                            </p>
                            <p style="margin: 0; font-size: 12px; color: #cbd5e1;">
                                อีเมลนี้ถูกส่งอัตโนมัติ กรุณาอย่าตอบกลับ
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
