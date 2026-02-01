

@can('View Farmers')
<a href="{{route('investment.farmer.details', $row->id)}}" class="btn btn-secondary btn-link btn-md">
    <i class="bx bx-show"></i>
</a>
@endcan
@can('Update Farmers')
<button class="btn btn-primary btn-link btn-md edit-farmer" id="edit-farmer" data-id="{{ $row->id }}">
    <i class="bx bxs-edit bx-tada"></i>
</button>
@endcan
@can('Delete Farmers')
<button class="btn btn-warning btn-link btn-md delete-farmer" data-id="{{ $row->id }}">
    <i class="bx bx-trash-alt"></i>
</button>
@endcan



