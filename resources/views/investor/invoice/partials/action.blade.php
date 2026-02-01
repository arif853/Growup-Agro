<div class="text-center">
    @if($row->invoice_no)
    <a href="{{route('invoice.pdf', $row?->invoice_no??0)}}" class="btn btn-info btn-link btn-md" title="View Invoice"><i class='bx bx-printer'></i></a>
    <a href="{{route('invoice.pdf', $row?->invoice_no??0)}}" download class="btn btn-success btn-link btn-md" title="Download Invoice"><i class='bx bx-download'></i></a>
    @endif
</div>
