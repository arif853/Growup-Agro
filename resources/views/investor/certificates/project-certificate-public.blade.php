<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<!-- Open Graph / Facebook & WhatsApp -->
<meta property="og:title" content="Investment Certificate - {{ $investor->name }}">
<meta property="og:description" content="{{ $investor->name }} invested in {{ $project->project_name }} with an ROI of {{ $project->annual_roi ?? '0' }}%">
<meta property="og:image" content="{{ asset('storage/'.$setting->favicon) }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:type" content="website">

<!-- Twitter / X -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Investment Certificate - {{ $investor->name }}">
<meta name="twitter:description" content="{{ $investor->name }} invested in {{ $project->project_name }}.">
<meta name="twitter:image" content="{{ asset('storage/'.$setting->favicon) }}">

<link rel="shortcut icon" href="{{ asset('storage/'.$setting->favicon) }}" type="image/x-icon">

<title>Investment Certificate - {{ $investor->name }}</title>
<style>
    body {
        background: #e9e9e9;
        font-family: 'Times New Roman', serif;
        color: #333;
        margin: 0;
        padding: 0;
    }
    .certificate-container {
        max-width: 900px;
        margin: 40px auto;
        background: #fff;
        border: 12px solid #d4af37; /* slightly thicker */
        padding: 50px;
        position: relative;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }
    .certificate h2 {
        text-align: center;
        font-size: 36px; /* increased */
        margin-bottom: 15px;
    }
    .certificate h4 {
        text-align: center;
        font-style: italic;
        color: #666;
        font-size: 22px; /* increased */
        margin-bottom: 35px;
    }
    .gold-text {
        color: #d4af37;
        font-weight: bold;
        font-size: 28px; /* increased */
        text-align: center;
        display: block;
        margin: 15px 0;
    }
    .certificate p {
        text-align: center;
        font-size: 20px; /* increased */
        margin: 8px 0;
    }
    .certificate-footer {
        text-align: left; /* aligned left */
        margin-top: 50px;
        font-size: 16px; /* increased */
        color: #666;
    }
    .seal {
        position: absolute;
        bottom: 20px;
        right: 20px;
        width: 120px; /* slightly larger */
        height: 120px;
        background: radial-gradient(circle, #d4af37 0%, #b8860b 80%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        color: white;
        border: 4px solid #fff;
        box-shadow: 0 0 10px rgba(0,0,0,0.3);
        font-size: 16px;
    }
</style>
</head>
<body>
<div class="certificate-container">
    <div class="certificate">
        <h2>Certificate of Investment</h2>
        <h4>This is to certify that</h4>

        <span class="gold-text">{{ $investor->name }}</span>

        <p>has invested in the project:</p>
        <span class="gold-text">{{ $project->project_name }}</span>

        <p>Business Type: <strong>{{ $project?->businessType?->name ?? 'N/A' }}</strong></p>
        <p>Investment Amount: <strong>{{ number_format($project->projectInvestment()->where('investor_id', $investor->id)->sum('amount'), 2) }}/=</strong></p>
        <p>Start Date: {{ \Carbon\Carbon::parse($project->project_start_date)->format('d M, Y') }}</p>
        <p>End Date: {{ \Carbon\Carbon::parse($project->project_end_date)->format('d M, Y') }}</p>
        <p>Annual ROI: {{ $project->annual_roi ?? '0' }}%</p>

        <div class="seal">APPROVED</div>

        <div class="certificate-footer">
            Issued on: {{ $project->project_end_date ? \Carbon\Carbon::parse($project->project_end_date)->format('d M, Y') : '' }}
        </div>
    </div>
</div>
</body>
</html>
