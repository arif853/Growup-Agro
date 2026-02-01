@if($row->type == 'deposit' && $row->depositRequest)
    @php
        $statusClass = [
            'pending' => 'warning',
            'approved' => 'success',
            'rejected' => 'danger'
        ][$row->depositRequest->status];
    @endphp
    <span class="badge badge-{{ $statusClass }}">{{ ucfirst($row->depositRequest->status) }}</span>
@elseif($row->type == 'withdraw' && $row->withdrawRequest)
    @php
        $statusClass = [
            'pending' => 'warning',
            'approved' => 'success',
            'rejected' => 'danger'
        ][$row->withdrawRequest->status];
    @endphp
<span class="badge badge-{{ $statusClass }}">{{ ucfirst($row->withdrawRequest->status) }}</span>
@else
    <span class="badge badge-info">Completed</span>
@endif
@if($row->note)
    <br>
    <button type="button" class="mt-1 custom-border-warning-1 btn p-0 px-2">
        <p class="project-semi-title-3">Note: {{ $row->note }}</p>
    </button>
@endif
