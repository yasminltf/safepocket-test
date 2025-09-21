<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Special Discount Code</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f9f9f9;
            padding: 30px;
            border-radius: 0 0 10px 10px;
        }
        .discount-code {
            background: #fff;
            border: 2px dashed #667eea;
            padding: 20px;
            text-align: center;
            margin: 20px 0;
            border-radius: 10px;
        }
        .code {
            font-size: 32px;
            font-weight: bold;
            color: #667eea;
            letter-spacing: 2px;
            margin: 10px 0;
        }
        .discount-percentage {
            font-size: 24px;
            color: #28a745;
            font-weight: bold;
        }
        .validity {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .cta-button {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            color: #666;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🎉 @trans('emails.discountCode.title')</h1>
        <p>@trans('emails.discountCode.greeting', ['name' => $user->name])</p>
    </div>

    <div class="content">
        <h2>{{ $discountCode->name }}</h2>
        <p>{{ $discountCode->description }}</p>

        <div class="discount-code">
            <div class="discount-percentage">{{ $discountCode->discount_percentage }}@trans('emails.discountCode.discountPercentage')</div>
            <div class="code">{{ $discountCode->code }}</div>
            <p>@trans('emails.discountCode.useCode')</p>
        </div>

        @if($discountCode->type === 'time_based' && $discountCode->valid_until)
        <div class="validity">
            <strong>⏰ @trans('emails.discountCode.limitedTime')</strong><br>
            @trans('emails.discountCode.validUntil', ['date' => $discountCode->valid_until->format('F d, Y \a\t g:i A')])
        </div>
        @endif

        @if($discountCode->type === 'count_based' && $discountCode->max_usage_count)
        <div class="validity">
            <strong>🎯 @trans('emails.discountCode.limitedUsage')</strong><br>
            @trans('emails.discountCode.maxUsage', ['count' => $discountCode->max_usage_count])
        </div>
        @endif

        <p><strong>@trans('emails.discountCode.howToUse')</strong></p>
        <ol>
            <li>@trans('emails.discountCode.step1')</li>
            <li>@trans('emails.discountCode.step2', ['code' => $discountCode->code])</li>
            <li>@trans('emails.discountCode.step3')</li>
            <li>@trans('emails.discountCode.step4')</li>
        </ol>

        <a href="{{ route('profile.settings') }}" class="cta-button">@trans('emails.discountCode.claimButton')</a>

        <div class="footer">
            <p>@trans('emails.common.automatedMessage')</p>
            <p>@trans('emails.common.contactSupport')</p>
        </div>
    </div>
</body>
</html>
