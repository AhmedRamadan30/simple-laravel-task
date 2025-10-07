<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Details</title>
    <style>
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px solid #4F46E5;
        }
        .header h1 {
            color: #4F46E5;
            margin: 0;
        }
        .section {
            margin-bottom: 20px;
        }
        .section-title {
            background-color: #4F46E5;
            color: white;
            padding: 10px;
            margin-bottom: 15px;
            font-size: 16px;
            font-weight: bold;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
        }
        .info-table td {
            padding: 10px;
            border-bottom: 1px solid #e5e7eb;
        }
        .info-table td:first-child {
            font-weight: bold;
            color: #4F46E5;
            width: 40%;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            font-size: 12px;
            color: #6b7280;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Application Details</h1>
        <p>Application ID: #{{ $application->id }}</p>
    </div>

    <div class="section">
        <div class="section-title">Applicant Information</div>
        <table class="info-table">
            <tr>
                <td>Full Name:</td>
                <td>{{ $application->user->name }}</td>
            </tr>
            <tr>
                <td>User Email:</td>
                <td>{{ $application->user->email }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Contact Information</div>
        <table class="info-table">
            <tr>
                <td>Contact Email:</td>
                <td>{{ $application->contact_email }}</td>
            </tr>
            <tr>
                <td>Contact Phone:</td>
                <td>{{ $application->contact_phone }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Personal Information</div>
        <table class="info-table">
            <tr>
                <td>Date of Birth:</td>
                <td>{{ $application->date_of_birth->format('F d, Y') }}</td>
            </tr>
            <tr>
                <td>Age:</td>
                <td>{{ $application->date_of_birth->age }} years</td>
            </tr>
            <tr>
                <td>Gender:</td>
                <td>{{ ucfirst($application->gender) }}</td>
            </tr>
            <tr>
                <td>Country:</td>
                <td>{{ $application->country }}</td>
            </tr>
        </table>
    </div>

    @if($application->comments)
    <div class="section">
        <div class="section-title">Comments</div>
        <p style="padding: 10px; background-color: #f9fafb; border-radius: 5px;">
            {{ $application->comments }}
        </p>
    </div>
    @endif

    @if($application->files && count($application->files) > 0)
    <div class="section">
        <div class="section-title">Uploaded Files</div>
        <table class="info-table">
            @foreach($application->files as $index => $file)
            <tr>
                <td>File {{ $index + 1 }}:</td>
                <td>{{ $file['original_name'] ?? 'N/A' }}</td>
            </tr>
            @endforeach
        </table>
    </div>
    @endif

    <div class="section">
        <div class="section-title">Submission Details</div>
        <table class="info-table">
            <tr>
                <td>Submitted At:</td>
                <td>{{ $application->created_at->format('F d, Y - h:i A') }}</td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <p>This is an official application document.</p>
        <p>Generated on {{ now()->format('F d, Y - h:i A') }}</p>
    </div>
</body>
</html>
