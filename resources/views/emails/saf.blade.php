<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subjectText }}</title>
    <style>
        body { margin: 0; padding: 0; background: #f1f5f9; font-family: 'Segoe UI', Arial, sans-serif; }
        .wrap { max-width: 560px; margin: 24px auto; background: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 30px rgba(15,23,42,.08); }
        .head { background: linear-gradient(135deg, #6366f1, #22d3ee); padding: 28px 32px; }
        .head .logo { display: inline-block; width: 44px; height: 44px; border-radius: 12px; background: #fff; color: #6366f1; font-weight: 800; font-size: 22px; text-align: center; line-height: 44px; }
        .head h1 { color: #fff; font-size: 20px; margin: 14px 0 0; }
        .body { padding: 32px; color: #334155; font-size: 15px; line-height: 1.6; }
        .body p { margin: 0 0 14px; }
        .btn { display: inline-block; background: linear-gradient(135deg, #6366f1, #22d3ee); color: #fff !important; text-decoration: none; padding: 12px 26px; border-radius: 10px; font-weight: 700; margin: 8px 0 14px; }
        .code { display: inline-block; background: #f1f5f9; border: 2px dashed #6366f1; color: #4f46e5; font-size: 30px; font-weight: 800; letter-spacing: 6px; padding: 14px 24px; border-radius: 12px; margin: 6px 0 18px; }
        .meta { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 14px 18px; font-size: 13px; color: #64748b; }
        .foot { padding: 20px 32px; background: #f8fafc; font-size: 12px; color: #94a3b8; text-align: center; border-top: 1px solid #e2e8f0; }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="head">
            <span class="logo">S</span>
            <h1>{{ $subjectText }}</h1>
        </div>
        <div class="body">
            <p>Hello <strong>{{ $greeting }}</strong>,</p>
            @foreach ($lines as $line)
                @if ($line === '###OTP###')
                    <div style="text-align:center"><span class="code">{{ $otpCode ?? '' }}</span></div>
                @else
                    <p>{!! $line !!}</p>
                @endif
            @endforeach

            @if ($actionText && $actionUrl)
                <div style="text-align:center">
                    <a class="btn" href="{{ $actionUrl }}">{{ $actionText }}</a>
                </div>
            @endif

            <div class="meta">
                If you did not request this email, no action is needed. Please ignore it or contact our support team.
            </div>
        </div>
        <div class="foot">
            &copy; {{ date('Y') }} {{ setting('site_name', 'SAFA') }} &middot; {{ setting('support_email', 'support@safa.tasks') }}
        </div>
    </div>
</body>
</html>
