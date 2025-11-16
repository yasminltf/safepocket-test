<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@trans('emails.newDeviceLogin.subject')</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f8f9fa;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            background-color: #f25a45;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            color: #ffffff;
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        .content {
            padding: 40px 30px;
        }
        .icon {
            width: 60px;
            height: 60px;
            background-color: #f25a45;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 24px;
            color: #ffffff;
        }
        .message {
            text-align: center;
            margin-bottom: 30px;
        }
        .message h2 {
            color: #333;
            font-size: 20px;
            margin-bottom: 15px;
        }
        .message p {
            color: #666;
            margin-bottom: 15px;
        }
        .device-details {
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .device-details h3 {
            color: #495057;
            margin: 0 0 15px 0;
            font-size: 16px;
        }
        .device-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 15px;
        }
        .device-info-item {
            background-color: #ffffff;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #e9ecef;
        }
        .device-info-label {
            font-weight: 600;
            color: #495057;
            font-size: 12px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        .device-info-value {
            color: #333;
            font-size: 14px;
        }
        .security-notice {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .security-notice h3 {
            color: #856404;
            margin: 0 0 10px 0;
            font-size: 16px;
        }
        .security-notice p {
            color: #856404;
            margin: 0;
            font-size: 14px;
        }
        .action-buttons {
            text-align: center;
            margin: 30px 0;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            margin: 0 10px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
        }
        .btn-primary {
            background-color: #007bff;
            color: #ffffff;
        }
        .btn-secondary {
            background-color: #6c757d;
            color: #ffffff;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 20px 30px;
            text-align: center;
            border-top: 1px solid #e9ecef;
        }
        .footer p {
            color: #6c757d;
            font-size: 14px;
            margin: 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header" style="background-color: #f25a45; padding: 30px; text-align: center;">
            <h1 style="color: #ffffff; margin: 0; font-size: 24px; font-weight: 600;">SafePocket</h1>
        </div>
        
        <div class="content">
            <div class="icon" style="width: 60px; height: 60px; background-color: #f25a45; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 24px; color: #ffffff;">
                🔒
            </div>
            
            <div class="message">
                <h2>@trans('emails.newDeviceLogin.title')</h2>
                <p>@trans('emails.newDeviceLogin.greeting', ['name' => $user->name])</p>
                <p>@trans('emails.newDeviceLogin.message')</p>
            </div>
            
            <div class="device-details">
                <h3>@trans('emails.newDeviceLogin.deviceInformation')</h3>
                <div class="device-info">
                    <div class="device-info-item">
                        <div class="device-info-label">@trans('emails.newDeviceLogin.deviceName')</div>
                        <div class="device-info-value">{{ $deviceInfo['device_name'] }}</div>
                    </div>
                    <div class="device-info-item">
                        <div class="device-info-label">@trans('emails.newDeviceLogin.deviceType')</div>
                        <div class="device-info-value">{{ ucfirst($deviceInfo['device_type']) }}</div>
                    </div>
                    <div class="device-info-item">
                        <div class="device-info-label">@trans('emails.newDeviceLogin.operatingSystem')</div>
                        <div class="device-info-value">{{ $deviceInfo['operating_system'] }}</div>
                    </div>
                    <div class="device-info-item">
                        <div class="device-info-label">@trans('emails.newDeviceLogin.browser')</div>
                        <div class="device-info-value">{{ $deviceInfo['browser'] }}</div>
                    </div>
                    <div class="device-info-item">
                        <div class="device-info-label">@trans('emails.newDeviceLogin.ipAddress')</div>
                        <div class="device-info-value">{{ $deviceInfo['ip_address'] }}</div>
                    </div>
                    <div class="device-info-item">
                        <div class="device-info-label">@trans('emails.newDeviceLogin.location')</div>
                        <div class="device-info-value">{{ $deviceInfo['location'] }}</div>
                    </div>
                </div>
                <p><strong>@trans('emails.newDeviceLogin.loginTime'):</strong> {{ $loginTime }}</p>
            </div>
            
            <div class="security-notice">
                <h3>@trans('emails.newDeviceLogin.securityNotice')</h3>
                <p>@trans('emails.newDeviceLogin.securityMessage')</p>
                <ul style="margin: 10px 0; padding-left: 20px;">
                    <li>@trans('emails.newDeviceLogin.action1')</li>
                    <li>@trans('emails.newDeviceLogin.action2')</li>
                    <li>@trans('emails.newDeviceLogin.action3')</li>
                </ul>
            </div>
            
            <div class="action-buttons">
                <a href="{{ route('profile.security') }}" class="btn btn-primary">@trans('emails.newDeviceLogin.reviewSecuritySettings')</a>
                <a href="{{ route('profile.devices') }}" class="btn btn-secondary">@trans('emails.newDeviceLogin.manageDevices')</a>
            </div>
        </div>
        
        <div class="footer">
            <p>@trans('emails.newDeviceLogin.footer')</p>
            <p>@trans('emails.newDeviceLogin.copyright', ['year' => date('Y')])</p>
        </div>
    </div>
</body>
</html>
