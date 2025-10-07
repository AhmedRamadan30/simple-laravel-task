<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Application Submitted</title>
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
            background-color: #4F46E5;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }
        .content {
            background-color: #f9fafb;
            padding: 20px;
            border: 1px solid #e5e7eb;
            border-radius: 0 0 5px 5px;
        }
        .info-row {
            margin-bottom: 15px;
            padding: 10px;
            background-color: white;
            border-radius: 5px;
        }
        .label {
            font-weight: bold;
            color: #4F46E5;
        }
        .footer {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            font-size: 12px;
            color: #6b7280;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>New Application Submitted</h1>
    </div>

    <div class="content">
        <p>A new application has been submitted by <strong>{{ $application->user->name }}</strong>.</p>

        <div class="info-row">
            <span class="label">Applicant Name:</span> {{ $application->user->name }}
        </div>

        <div class="info-row">
            <span class="label">User Email:</span> {{ $application->user->email }}
        </div>

        <div class="info-row">
            <span class="label">Contact Email:</span> {{ $application->contact_email }}
        </div>

        <div class="info-row">
            <span class="label">Contact Phone:</span> {{ $application->contact_phone }}
        </div>

        <div class="info-row">
            <span class="label">Date of Birth:</span> {{ $application->date_of_birth->format('F d, Y') }}
        </div>

        <div class="info-row">
            <span class="label">Gender:</span> {{ ucfirst($application->gender) }}
        </div>

        <div class="info-row">
            <span class="label">Country:</span> {{ $application->country }}
        </div>

        @if($application->comments)
        <div class="info-row">
            <span class="label">Comments:</span><br>
            {{ $application->comments }}
        </div>
        @endif

        <div class="info-row">
            <span class="label">Submitted At:</span> {{ $application->created_at->format('F d, Y - h:i A') }}
        </div>

        <p style="margin-top: 20px;">
            <strong>Note:</strong> The application details are attached as a PDF document, along with all uploaded files.
        </p>
    </div>

    <div class="footer">
        <p>This is an automated email. Please do not reply to this message.</p>
    </div>
</body>
</html>
