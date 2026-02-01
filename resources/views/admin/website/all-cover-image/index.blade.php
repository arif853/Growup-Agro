@extends('layouts.admin')
@section('title','Cover Image')

@push('styles')

@endpush

@section('content')
<div class="container">
    <div class="page-inner">
        <div class="card card-round">
            <div class="card-header">
                <h4><i class='bx bx-carousel bx-tada'></i> Cover Image</h4>
            </div>
            <div class="card-body">
                <table id="coverImageTable" class="table table-bordered">
                    <thead>
                        <tr>
                            <th>SL</th>
                            <th>Menu Name</th>
                            <th class="text-center w-50">Cover Image</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Dynamic Modal Container -->
<div id="editModalContainer"></div>
@endsection

@push('scripts')

<script>
$(document).ready(function () {
   let table = $('#coverImageTable').DataTable({
    processing: true,
    serverSide: true,
    ajax: "{{ route('all-cover-photo.index') }}",
    columns: [
        {
            data: 'DT_RowIndex',
            name: 'DT_RowIndex',
            orderable: false,   // ← ADD THIS
            searchable: false   // ← ADD THIS
        },
        { data: 'name', name: 'name' },
        {
            data: 'cover_image',
            name: 'cover_image',
            orderable: false,
            searchable: false
        },
        {
            data: 'status',
            name: 'status',
            orderable: false,
            searchable: false
        },
        {
            data: 'action',
            name: 'action',
            orderable: false,
            searchable: false
        }
    ]
});


    // Open edit modal
    $(document).on('click', '.btn-edit', function () {
        const id = $(this).data('id');
        $.get(`/dashboard/website/all/cover-photo/edit/${id}`, function (response) {
            $('#editModalContainer').html(response);
            $('#edit-cover-' + id).modal('show');
        });
    });

    // Submit AJAX update
    $(document).on('submit', '.update-cover-form', function (e) {
        e.preventDefault();
        const form = $(this);
        const id = form.data('id');
        const formData = new FormData(this);

        $.ajax({
            url: `/dashboard/website/all/cover-photo/update/${id}`,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-HTTP-Method-Override': 'PUT'
            },
            success: function (res) {
                if (res.success) {
                    $('#edit-cover-' + id).modal('hide');
                    table.ajax.reload(null, false);

                    Swal.fire({
                        icon: 'success',
                        title: 'Updated!',
                        text: res.message,
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            },
            error: function (xhr) {
                let errorMessage = 'Something went wrong!';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: errorMessage,
                    confirmButtonColor: '#d33'
                });
            }
        });
    });
});



$(document).on('click', '.toggle-status', function () {
    let id = $(this).data('id');
    let $badge = $(this);

    Swal.fire({
        title: 'Are you sure?',
        text: "You want to change the status!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, change it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/dashboard/website/all/cover-photo/toggle-status/${id}`,
                type: 'GET',
                success: function (res) {
                    if (res.success) {
                        // Update badge class and text based on response
                        if (res.status == 1) {
                            $badge.removeClass('badge-danger').addClass('badge-success').text('Active');
                        } else {
                            $badge.removeClass('badge-success').addClass('badge-danger').text('Inactive');
                        }

                        Swal.fire({
                            icon: 'success',
                            title: 'Updated!',
                            text: res.message,
                            timer: 2000,
                            showConfirmButton: false
                        });
                    }
                },
                error: function () {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Failed to change status!',
                    });
                }
            });
        }
    });
});

</script>
@endpush
