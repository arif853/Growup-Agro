@can('Toggle Farmers')
    <div class="button r" id="button-1">
        <input type="checkbox" class="checkbox toggle-status" data-id="{{ $row->id }}" {{ $row->status == 0 ? 'checked' : '' }}>
        <div class="knobs"></div>
        <div class="layer"></div>
    </div>
@endcan
