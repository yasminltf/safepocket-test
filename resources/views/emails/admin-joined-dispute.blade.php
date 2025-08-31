<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Joined Your Dispute</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        .content {
            padding: 30px;
        }
        .greeting {
            font-size: 18px;
            margin-bottom: 20px;
            color: #2c3e50;
        }
        .dispute-info {
            background-color: #f8f9fa;
            border-left: 4px solid #007bff;
            padding: 20px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .dispute-info h3 {
            margin: 0 0 10px 0;
            color: #007bff;
            font-size: 16px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin: 8px 0;
            padding: 4px 0;
        }
        .info-label {
            font-weight: 600;
            color: #495057;
        }
        .info-value {
            color: #6c757d;
        }
        .admin-section {
            background-color: #e8f5e8;
            border: 1px solid #d4edda;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            text-align: center;
        }
        .admin-section .admin-icon {
            font-size: 48px;
            color: #28a745;
            margin-bottom: 10px;
        }
        .admin-section h3 {
            color: #155724;
            margin: 10px 0;
        }
        .admin-section p {
            color: #155724;
            margin: 10px 0;
        }
        .button {
            display: inline-block;
            padding: 12px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            margin: 20px 0;
            transition: transform 0.2s ease;
        }
        .button:hover {
            transform: translateY(-1px);
        }
        .button-container {
            text-align: center;
            margin: 30px 0;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            color: #6c757d;
            font-size: 14px;
        }
        .footer a {
            color: #007bff;
            text-decoration: none;
        }
        .next-steps {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .next-steps h3 {
            color: #856404;
            margin: 0 0 15px 0;
        }
        .next-steps ul {
            margin: 0;
            padding-left: 20px;
            color: #856404;
        }
        .next-steps li {
            margin: 8px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🛡️ SafePocket Agent Assigned</h1>
        </div>
        
        <div class="content">
            <div class="greeting">
                Hello {{ $user->name() }},
            </div>
            
            <p>Good news! A SafePocket Agent has joined your dispute and will help resolve the issue.</p>
            
            <div class="admin-section">
                <div class="admin-icon">👨‍💼</div>
                <h3>SafePocket Agent has joined your dispute</h3>
                <p>Our support team is now actively working on your case and will help facilitate a fair resolution.</p>
            </div>
            
            <div class="dispute-info">
                <h3>📋 Dispute Details</h3>
                <div class="info-row">
                    <span class="info-label">Dispute ID:</span>
                    <span class="info-value">#{{ $dispute->id }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Transaction ID:</span>
                    <span class="info-value">#{{ $transaction->id }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Product:</span>
                    <span class="info-value">{{ $transaction->product?->title ?? 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Dispute Reason:</span>
                    <span class="info-value">{{ $dispute->reason }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Assigned Agent:</span>
                    <span class="info-value">{{ $admin->name() }}</span>
                </div>
            </div>
            
            <div class="next-steps">
                <h3>🎯 What Happens Next?</h3>
                <ul>
                    <li>The SafePocket Agent will review your dispute and the transaction details</li>
                    <li>You can continue chatting with the other party and the agent</li>
                    <li>The agent may ask for additional information or clarification</li>
                    <li>The agent will work towards a fair resolution for all parties</li>
                    <li>You'll receive notifications for any updates or agent messages</li>
                </ul>
            </div>
            
            <div class="button-container">
                <a href="{{ $disputeUrl }}" class="button">
                    💬 Continue Chat
                </a>
            </div>
            
            <p><strong>Important:</strong> Please continue to communicate respectfully and provide any requested information promptly to help resolve this dispute quickly.</p>
            
            <p>If you have any urgent concerns, you can contact our support team directly.</p>
        </div>
        
        <div class="footer">
            <p>
                This email was sent by SafePocket regarding dispute #{{ $dispute->id }}<br>
                <a href="{{ config('app.url') }}">Visit SafePocket</a> |
                <a href="{{ config('app.url') }}/support">Contact Support</a>
            </p>
            <p>
                <small>© {{ date('Y') }} SafePocket. All rights reserved.</small>
            </p>
        </div>
    </div>
</body>
</html>
