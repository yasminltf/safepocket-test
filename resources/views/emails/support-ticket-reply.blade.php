<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support Ticket Reply</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .content {
            padding: 30px;
        }
        .ticket-info {
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .ticket-info h3 {
            margin: 0 0 10px 0;
            color: #667eea;
        }
        .message-content {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 20px;
            margin: 20px 0;
        }
        .button {
            display: inline-block;
            padding: 12px 24px;
            background: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            margin: 20px 0;
        }
        .footer {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            color: #666;
            font-size: 14px;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            background: #28a745;
            color: white;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>💬 Support Ticket Reply</h1>
            <p>Your support ticket has received a new reply</p>
        </div>
        
        <div class="content">
            <p>Hello {{ $supportTicket->user->name }},</p>
            
            <p>You have received a new reply to your support ticket. Here are the details:</p>
            
            <div class="ticket-info">
                <h3>📋 Ticket Information</h3>
                <p><strong>Ticket #:</strong> {{ $supportTicket->id }}</p>
                <p><strong>Subject:</strong> {{ $supportTicket->title }}</p>
                <p><strong>Status:</strong> <span class="status-badge">{{ ucfirst($supportTicket->status) }}</span></p>
                <p><strong>Category:</strong> {{ $supportTicket->category?->name ?? 'General' }}</p>
                <p><strong>Priority:</strong> {{ $supportTicket->priority?->name ?? 'Normal' }}</p>
            </div>
            
            <h3>💭 Latest Reply:</h3>
            <div class="message-content">
                <p><strong>From:</strong> {{ $supportMessage->user?->name ?? 'Support Team' }} (Support Team)</p>
                <p><strong>Date:</strong> {{ $supportMessage->created_at ? $supportMessage->created_at->format('M j, Y \a\t g:i A') : 'Just now' }}</p>
                <hr style="margin: 15px 0; border: none; border-top: 1px solid #eee;">
                <div style="white-space: pre-wrap;">{{ $supportMessage->content }}</div>
            </div>
            
            <div style="text-align: center;">
                <a href="{{ config('app.url') }}/support/{{ $supportTicket->id }}" class="button">
                    View Full Ticket & Reply
                </a>
            </div>
            
            <div style="background: #fff3cd; border: 1px solid #ffeaa7; border-radius: 6px; padding: 15px; margin: 20px 0;">
                <p style="margin: 0; color: #856404;"><strong>💡 Need More Help?</strong></p>
                <p style="margin: 5px 0 0 0; color: #856404;">You can reply to this ticket by logging into your account and visiting the support section.</p>
            </div>
        </div>
        
        <div class="footer">
            <p><strong>SafePocket Support Team</strong></p>
            <p>This is an automated email. Please do not reply directly to this email.</p>
            <p>© {{ date('Y') }} SafePocket. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
