@can('Pdf WalletHistory')
<div class="d-flex justify-content-center">
    <a href="{{route('invoice.pdf', $row->invoice_no??0)}}" target="_blank" class="btn btn-info btn-link btn-md" title="View Invoice"><i class='bx bx-printer'></i></a>
    <a href="{{route('invoice.pdf', $row->invoice_no??0)}}" download class="btn btn-success btn-link btn-md" title="Download Invoice"><i class='bx bx-download'></i></a>
</div>
@endcan
