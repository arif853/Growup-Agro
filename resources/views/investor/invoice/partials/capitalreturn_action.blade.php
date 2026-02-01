<div class="text-center">
    @if($row->invoice_no)
        <!-- View PDF in browser -->
        <a href="{{ route('investmentreturn.pdf', $row->invoice_no) }}" class="btn btn-info btn-link btn-md" title="View Invoice">
            <i class='bx bx-printer'></i>
        </a>

        <!-- Download PDF -->
        <a href="{{ route('investmentreturn.pdf', $row->invoice_no) }}?download=1" download class="btn btn-success btn-link btn-md" title="Download Invoice">
            <i class='bx bx-download'></i>
        </a>
    @endif
</div>
