@php
    /*
     * Email transaksional Pabalu (verifikasi email, atur ulang kata sandi, dst.).
     * HTML khusus email: tabel + gaya inline agar tampil sama di Gmail, Outlook & aplikasi email HP.
     * Logo ditanam (CID) saat dikirim, jadi tetap tampil tanpa bergantung pada server.
     *
     * Variabel: $preheader, $badge, $title, $greeting, $intro (array), $actionText, $actionUrl,
     *           $note (opsional), $steps (array opsional), $outro (array), $recipient
     */
    $red = '#E30100';
    $logo = isset($message) ? $message->embed(public_path('img/logo-email.png')) : asset('img/logo-email.png');
    $font = "'Plus Jakarta Sans', 'Segoe UI', Roboto, Helvetica, Arial, sans-serif";
@endphp
<!DOCTYPE html>
<html lang="id" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="x-apple-disable-message-reformatting">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <title>{{ $title }}</title>
    <style>
        @media only screen and (max-width: 600px) {
            .container { width: 100% !important; }
            .px { padding-left: 24px !important; padding-right: 24px !important; }
            .title { font-size: 24px !important; }
        }
        a { color: {{ $red }}; }
    </style>
</head>
<body style="margin:0; padding:0; background:#f3f4f6; -webkit-text-size-adjust:100%;">
    {{-- Teks pratinjau di daftar kotak masuk --}}
    <div style="display:none; max-height:0; overflow:hidden; mso-hide:all;">{{ $preheader }}&#8203;&nbsp;&#8203;&nbsp;&#8203;&nbsp;&#8203;&nbsp;</div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#f3f4f6;">
        <tr>
            <td align="center" style="padding:32px 12px;">
                <table role="presentation" class="container" width="560" cellpadding="0" cellspacing="0" border="0" style="width:560px; max-width:560px;">

                    {{-- Logo --}}
                    <tr>
                        <td align="center" style="padding:0 0 20px;">
                            <a href="{{ url('/') }}" target="_blank" style="text-decoration:none;">
                                <img src="{{ $logo }}" width="150" alt="Pabalu" style="display:block; width:150px; height:auto; border:0;">
                            </a>
                        </td>
                    </tr>

                    {{-- Kartu utama --}}
                    <tr>
                        <td style="background:#ffffff; border-radius:20px; overflow:hidden; box-shadow:0 1px 3px rgba(15,23,42,.06);">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                {{-- Pita merah Pabalu --}}
                                <tr>
                                    <td style="height:6px; line-height:6px; font-size:0; background:{{ $red }}; background-image:linear-gradient(90deg, #E30100, #FF5A36); border-radius:20px 20px 0 0;">&nbsp;</td>
                                </tr>
                                <tr>
                                    <td class="px" style="padding:36px 44px 8px; font-family:{!! $font !!};">
                                        <span style="display:inline-block; background:#FFF1F0; color:{{ $red }}; font-size:11px; font-weight:700; letter-spacing:1.6px; text-transform:uppercase; padding:6px 12px; border-radius:999px;">{{ $badge }}</span>
                                        <h1 class="title" style="margin:18px 0 0; font-size:28px; line-height:1.2; font-weight:800; color:#0f172a;">{{ $title }}</h1>
                                        <p style="margin:18px 0 0; font-size:16px; line-height:1.6; color:#0f172a; font-weight:600;">{{ $greeting }}</p>
                                        @foreach ($intro as $line)
                                            <p style="margin:10px 0 0; font-size:15px; line-height:1.65; color:#475569;">{{ $line }}</p>
                                        @endforeach
                                    </td>
                                </tr>

                                {{-- Tombol (bulletproof) --}}
                                <tr>
                                    <td class="px" align="left" style="padding:28px 44px 8px;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                                            <tr>
                                                <td align="center" bgcolor="{{ $red }}" style="border-radius:12px; background:{{ $red }}; background-image:linear-gradient(135deg, #E30100, #FF5A36);">
                                                    <a href="{{ $actionUrl }}" target="_blank" style="display:inline-block; padding:15px 32px; font-family:{!! $font !!}; font-size:15px; font-weight:700; color:#ffffff; text-decoration:none; border-radius:12px;">{{ $actionText }} &rarr;</a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                @if (! empty($note))
                                    <tr>
                                        <td class="px" style="padding:20px 44px 0; font-family:{!! $font !!};">
                                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#FFF7ED; border-radius:12px;">
                                                <tr>
                                                    <td style="padding:12px 16px; font-size:13px; line-height:1.55; color:#9a3412;">&#9201;&nbsp; {{ $note }}</td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                @endif

                                @if (! empty($steps))
                                    <tr>
                                        <td class="px" style="padding:28px 44px 0; font-family:{!! $font !!};">
                                            <p style="margin:0 0 12px; font-size:12px; font-weight:700; letter-spacing:1.4px; text-transform:uppercase; color:#94a3b8;">Langkah selanjutnya</p>
                                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                                @foreach ($steps as $i => $step)
                                                    <tr>
                                                        <td width="36" valign="top" style="padding:0 0 12px;">
                                                            <span style="display:inline-block; width:26px; height:26px; line-height:26px; text-align:center; border-radius:50%; background:{{ $red }}; color:#ffffff; font-size:13px; font-weight:700;">{{ $i + 1 }}</span>
                                                        </td>
                                                        <td valign="top" style="padding:3px 0 12px; font-size:14px; line-height:1.5; color:#334155;">
                                                            <strong style="color:#0f172a;">{{ $step[0] }}</strong><br>
                                                            <span style="color:#64748b;">{{ $step[1] }}</span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </table>
                                        </td>
                                    </tr>
                                @endif

                                <tr>
                                    <td class="px" style="padding:16px 44px 0; font-family:{!! $font !!};">
                                        @foreach ($outro as $line)
                                            <p style="margin:10px 0 0; font-size:14px; line-height:1.6; color:#64748b;">{{ $line }}</p>
                                        @endforeach
                                        <p style="margin:22px 0 0; font-size:15px; line-height:1.6; color:#0f172a;">Salam hangat,<br><strong>Tim Pabalu</strong></p>
                                    </td>
                                </tr>

                                {{-- Link cadangan --}}
                                <tr>
                                    <td class="px" style="padding:28px 44px 36px; font-family:{!! $font !!};">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-top:1px solid #e2e8f0;">
                                            <tr>
                                                <td style="padding-top:18px; font-size:12px; line-height:1.6; color:#94a3b8;">
                                                    Tombol tidak bisa diklik? Salin dan tempel link berikut ke browser Anda:<br>
                                                    <a href="{{ $actionUrl }}" target="_blank" style="color:{{ $red }}; word-break:break-all;">{{ $actionUrl }}</a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td align="center" class="px" style="padding:24px 32px 0; font-family:{!! $font !!}; font-size:12px; line-height:1.7; color:#94a3b8;">
                            <p style="margin:0;">Butuh bantuan? Hubungi CS Pabalu atau tanyakan ke asisten AI di <a href="{{ url('/') }}" style="color:#64748b; text-decoration:underline;">pabalu.id</a>.</p>
                            <p style="margin:8px 0 0;">Email ini dikirim ke {{ $recipient }} karena ada aktivitas pada Akun Pabalu dengan alamat tersebut.</p>
                            <p style="margin:8px 0 0; font-weight:600; color:#64748b;">&copy; {{ date('Y') }} Pabalu &middot; Smart Solution For UMKM</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
