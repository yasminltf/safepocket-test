<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>New Contact Message</title>
        <style>
            body {
                font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
                background-color: #f9fafb;
                color: #111827;
                margin: 0;
                padding: 0;
            }

            .email-container {
                max-width: 600px;
                margin: 40px auto;
                background-color: #ffffff;
                border-radius: 8px;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
                overflow: hidden;
            }

            .header {
                background-color: #2563eb;
                color: white;
                padding: 24px;
                text-align: center;
            }

            .content {
                padding: 24px;
            }

            .content h2 {
                margin-top: 0;
                color: #1f2937;
            }

            .section {
                margin-bottom: 16px;
            }

            .section label {
                font-weight: 600;
                display: block;
                margin-bottom: 4px;
                color: #374151;
            }

            .section p {
                margin: 0;
                padding: 12px;
                background-color: #f3f4f6;
                border-radius: 6px;
                word-break: break-word;
            }

            .footer {
                padding: 16px;
                font-size: 14px;
                color: #6b7280;
                text-align: center;
                background-color: #f9fafb;
            }
        </style>
    </head>
    <body>
        <div class="email-container">
            <div class="header">
                <h1>📩 New Contact Message</h1>
            </div>
            <div class="content">
                <div class="section">
                    <label>From:</label>
                    <p>{{ $email }}</p>
                </div>

                <div class="section">
                    <label>Message:</label>
                    <p>{{ $messageText }}</p>
                </div>
            </div>
            <div class="footer">
                This message was sent from website contact form.
            </div>
        </div>
    </body>
</html>
