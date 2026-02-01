@extends('layouts.investor')
@section('title', 'Investment Certificates')

@push('styles')
<style>
    .certificate-card {
        border: none;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        margin-bottom: 30px;
        border-radius: 12px;
        overflow: hidden;
    }
    .certificate {
        background: #fff url("{{ asset('images/certificate-bg.png') }}") no-repeat center;
        background-size: cover;
        border: 10px solid #d4af37; /* gold border */
        padding: 40px;
        font-family: 'Times New Roman', serif;
        position: relative;
        min-height: 480px;
    }
    .certificate h2 {
        font-size: 28px;
        font-weight: bold;
        text-align: center;
        color: #333;
        margin-bottom: 20px;
    }
    .certificate h4 {
        text-align: center;
        font-style: italic;
        margin-bottom: 30px;
        color: #666;
    }
    .certificate .gold-text {
        color: #d4af37;
        font-weight: bold;
    }
    .certificate .seal {
        position: absolute;
        bottom: 20px;
        right: 20px;
        width: 100px;
        height: 100px;
        background: radial-gradient(circle, #d4af37 0%, #b8860b 80%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        color: white;
        border: 4px solid #fff;
        box-shadow: 0 0 10px rgba(0,0,0,0.3);
    }
    .certificate p {
        font-size: 16px;
        line-height: 1.6;
        text-align: center;
        margin-bottom: 10px;
    }
    .certificate .certificate-footer {
        position: absolute;
        bottom: 20px;
        left: 40px;
        font-size: 14px;
        color: #666;
    }
    .share-bar {
        border-top: 1px solid #eee;
        padding: 10px 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #fafafa;
    }
    .share-buttons {
        display: flex;
        gap: 8px;
    }
    .btn-share {
        color: #fff;
        padding: 5px 12px;
        text-decoration: none;
        border-radius: 5px;
        font-weight: bold;
        font-size: 12px;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: opacity 0.2s;
    }
    .btn-share:hover {
        color: #fff;
        opacity: 0.9;
    }
    .btn-copy {
        background-color: #6c757d;
    }
    .btn-whatsapp {
        background-color: #25D366;
    }
    .btn-facebook {
        background-color: #1877F2;
    }
    .share-bar a {
        text-decoration: none;
        margin-right: 8px;
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row mt-4">
            @forelse($projects as $project)
                @php
                    $shareLink = route('project.certificate.show', ['project' => $project->id, 'investor' => auth()->id()]);
                    $shareText = "Check out my investment certificate for the project '{$project->project_name}'!";
                    $whatsappUrl = "https://wa.me/?text=" . urlencode("$shareText $shareLink");
                    $facebookUrl = "https://www.facebook.com/sharer/sharer.php?u=" . urlencode($shareLink);
                @endphp

                <div class="col-md-6">
                    <div class="card certificate-card">
                        <div class="certificate">
                            <h2>Certificate of Investment</h2>
                            <h4>This is to certify that</h4>
                            <p class="gold-text" style="font-size:20px;">{{ auth()->user()->name }}</p>
                            <p>has invested in the project:</p>
                            <p class="gold-text">{{ $project->project_name }}</p>
                            <p>Business Type: <strong>{{ $project?->businessType?->name ?? 'N/A' }}</strong></p>
                            <p>Investment Amount:
                                <strong>{{ number_format($project?->projectInvestment()->where('investor_id', auth()->id())->sum('amount') ?? 0, 2) }}/=</strong>
                            </p>
                            <p>Start Date: {{ \Carbon\Carbon::parse($project->project_start_date)->format('d M, Y') }}</p>
                            <p>End Date: {{ \Carbon\Carbon::parse($project->project_end_date)->format('d M, Y') }}</p>
                            <p>Annual ROI: {{ $project->annual_roi ?? '0' }}%</p>
                            <div class="seal">APPROVED</div>
                            <div class="certificate-footer">
                                Issued on: {{ $project->project_end_date ? \Carbon\Carbon::parse($project->project_end_date)->format('d M, Y') : '' }}
                            </div>
                        </div>

                        <div class="share-bar">
                            <span><i class="fas fa-share-alt"></i> Share</span>
                            <div class="share-buttons">
                                <button class="btn-share btn-copy" data-project="{{ $project->id }}" onclick="copyToClipboard('{{ $shareLink }}', this)">
                                    <i class="fas fa-copy"></i> Copy Link
                                </button>
                                <a href="{{ $whatsappUrl }}" target="_blank" data-project="{{ $project->id }}" class="btn-share btn-whatsapp">
                                    <i class="fab fa-whatsapp"></i> WhatsApp
                                </a>
                                <a href="{{ $facebookUrl }}" target="_blank" data-project="{{ $project->id }}" class="btn-share btn-facebook">
                                    <i class="fab fa-facebook-f"></i> Facebook
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p>No certificates available.</p>
                </div>
            @endforelse
        </div>
        <div class="col-12 mt-3">
            {{ $projects->links('pagination::bootstrap-5') }}
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
function copyToClipboard(text, el) {
    if (navigator.clipboard) {
        navigator.clipboard.writeText(text).then(() => {
            const originalText = el.innerHTML;
            el.innerHTML = '<i class="fas fa-check"></i> Copied!';
            el.disabled = true;
            setTimeout(() => {
                el.innerHTML = originalText;
                el.disabled = false;
            }, 2000);
        });
    } else {
        // Fallback for older browsers
        const copyEl = document.createElement('textarea');
        copyEl.style.position = 'absolute';
        copyEl.style.left = '-9999px';
        copyEl.value = text;
        document.body.appendChild(copyEl);
        copyEl.select();
        document.execCommand('copy');
        document.body.removeChild(copyEl);

        const originalText = el.innerHTML;
        el.innerHTML = '<i class="fas fa-check"></i> Copied!';
        el.disabled = true;
        setTimeout(() => {
            el.innerHTML = originalText;
            el.disabled = false;
        }, 2000);
    }
}
</script>

<script>
$(document).ready(function() {

    $('.btn-whatsapp, .btn-facebook, .btn-copy').click(function() {
        var projectId = $(this).data('project');
        sendShareAjax(projectId);
    });

    function sendShareAjax(projectId) {
        $.ajax({
            url: "{{ route('project.certificate.loyalty-points') }}",
            method: 'GET', // you can keep GET or use POST
            data: { project_id: projectId },
            success: function(response) {
                console.log('Share logged:', response);
            },
            error: function(xhr, status, error) {
                console.error('Error logging share:', xhr.responseText || error);
            }
        });
    }

});

</script>
@endpush
