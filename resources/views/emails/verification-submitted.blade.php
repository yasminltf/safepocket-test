<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>New Verification Submission</title>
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
                background-color: #22c55e;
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

            .badge {
                display: inline-block;
                padding: 6px 12px;
                border-radius: 4px;
                font-weight: 600;
                font-size: 14px;
            }

            .badge-pending {
                background-color: #fef3c7;
                color: #92400e;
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
                <h1>New Verification Submission</h1>
            </div>
            <div class="content">
                <h2>A user has submitted verification documents for review</h2>

                <div class="section">
                    <label>User Name:</label>
                    <p>{{ $user->name }}</p>
                </div>

                <div class="section">
                    <label>User Email:</label>
                    <p>{{ $user->email }}</p>
                </div>

                <div class="section">
                    <label>User ID:</label>
                    <p>{{ $user->id }}</p>
                </div>

                <div class="section">
                    <label>Verification Method:</label>
                    <p>
                        @switch($verificationMethod)
                            @case('passport')
                                Passport
                                @break
                            @case('national_id')
                                National ID
                                @break
                            @case('driver_license')
                                Driver License
                                @break
                            @default
                                {{ $verificationMethod }}
                        @endswitch
                    </p>
                </div>

                <div class="section">
                    <label>Status:</label>
                    <p><span class="badge badge-pending">Pending Review</span></p>
                </div>

                <div class="section">
                    <label>Submitted At:</label>
                    <p>{{ $submittedAt }}</p>
                </div>
            </div>
            <div class="footer">
                Please review this verification request in the admin panel.
            </div>
        </div>
    </body>
</html>

