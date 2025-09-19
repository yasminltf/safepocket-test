<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Device Login Detected - SafePocket</title>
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
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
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
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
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
        <div class="header">
            <h1>SafePocket</h1>
        </div>
        
        <div class="content">
            <div class="icon">
                🔒
            </div>
            
            <div class="message">
                <h2>New Device Login Detected</h2>
                <p>Hello {{ $user->name }},</p>
                <p>We detected a login to your SafePocket account from a new device or browser.</p>
            </div>
            
            <div class="device-details">
                <h3>📱 Device Information</h3>
                <div class="device-info">
                    <div class="device-info-item">
                        <div class="device-info-label">Device Name</div>
                        <div class="device-info-value">{{ $deviceInfo['device_name'] }}</div>
                    </div>
                    <div class="device-info-item">
                        <div class="device-info-label">Device Type</div>
                        <div class="device-info-value">{{ ucfirst($deviceInfo['device_type']) }}</div>
                    </div>
                    <div class="device-info-item">
                        <div class="device-info-label">Operating System</div>
                        <div class="device-info-value">{{ $deviceInfo['operating_system'] }}</div>
                    </div>
                    <div class="device-info-item">
                        <div class="device-info-label">Browser</div>
                        <div class="device-info-value">{{ $deviceInfo['browser'] }}</div>
                    </div>
                    <div class="device-info-item">
                        <div class="device-info-label">IP Address</div>
                        <div class="device-info-value">{{ $deviceInfo['ip_address'] }}</div>
                    </div>
                    <div class="device-info-item">
                        <div class="device-info-label">Location</div>
                        <div class="device-info-value">{{ $deviceInfo['location'] }}</div>
                    </div>
                </div>
                <p><strong>Login Time:</strong> {{ $loginTime }}</p>
            </div>
            
            <div class="security-notice">
                <h3>🛡️ Security Notice</h3>
                <p>If you recognize this login, no action is needed. If you did not authorize this login, please:</p>
                <ul style="margin: 10px 0; padding-left: 20px;">
                    <li>Change your password immediately</li>
                    <li>Review your account activity</li>
                    <li>Contact our support team if you have concerns</li>
                </ul>
            </div>
            
            <div class="action-buttons">
                <a href="{{ route('profile.security') }}" class="btn btn-primary">Review Security Settings</a>
                <a href="{{ route('profile.devices') }}" class="btn btn-secondary">Manage Devices</a>
            </div>
        </div>
        
        <div class="footer">
            <p>This is an automated security notification from SafePocket. Please do not reply to this email.</p>
            <p>&copy; {{ date('Y') }} SafePocket. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
