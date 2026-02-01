<div class="text-center">
    <span class="badge {{ $row->status ? 'bg-success' : 'bg-warning' }}">
    {{ $row->status ? 'Running' : 'Inactive' }}
    </span>
    <div class="progress mt-2" style="height: 5px;">
        <div class="progress-bar bg-success" style="width: {{ $progress }}%"></div>
    </div>
    <small>{{ $progress }}% completed</small>
</div>
