@extends('layouts.admin')
@section('title','Project Investors')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-round">
                    <div class="card-header project-details-card-header">
                        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pb-2">
                            <div class="table-title">
                                <h4 class="project-details-card-header-title"><i class="bx bx-group bx-tada"></i> Project Investors</h4>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">

                        <div class="table-responsive">
                            <div id="add-row_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <table id="add-row" class="display table table-striped table-hover basic-datatables dataTable no-footer" role="grid" aria-describedby="add-row_info">
                                            <thead class="">
                                                <tr role="row">
                                                    <th class="sorting_asc" tabindex="0" aria-controls="add-row" rowspan="1" colspan="1" aria-sort="ascending">Sl</th>
                                                    <th class="sorting" tabindex="0" aria-controls="add-row" rowspan="1" colspan="1">Investor Info</th>
                                                    <th class="text-center sorting" tabindex="0" aria-controls="add-row" rowspan="1" colspan="1">Investment Amount</th>
                                                    <th class="text-center sorting" tabindex="0" aria-controls="add-row" rowspan="1" colspan="1">Investment Date</th>
                                                    <th class="text-center sorting" tabindex="0" aria-controls="add-row" rowspan="1" colspan="1">Invoice</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($investments as $key => $investment)
                                                    <tr role="row" class="odd">
                                                        <td class="sorting_1">{{$key+1}}</td>
                                                        <td>
                                                            <div class="d-flex align-items-center overflow-hidden w-100">
                                                                @if ($investment?->investor?->image)
                                                                    <img src="{{ asset('storage/'.$investment?->investor?->image) }}" class="rounded border avatar avatar-md me-2" alt="img">
                                                                @else
                                                                    <img src="{{ asset('admin/assets/img/user.jpg') }}" class="rounded border avatar avatar-md me-2" alt="img">
                                                                @endif
                                                                <div class="d-grid">
                                                                    <a href="{{ route('investor.details', $investment?->investor?->id) }}" class="text-start">
                                                                        <p class="project-semi-title-3 mb-0">{{$investment?->investor?->name}} ({{$investment?->investor?->investor_code}})</p>
                                                                    </a>
                                                                    <a href="tel:{{$investment?->investor?->phone}}" class="resource-file-size mt-1"><i class="bx bxs-phone"></i> {{$investment?->investor?->phone}}</a>
                                                                    <a href="mailto:{{$investment?->investor?->email}}" class="resource-file-size mt-0"><i class="bx bx-envelope me-1"></i>{{$investment?->investor?->email}}</a>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="text-center">
                                                            <span class="project-semi-title-3"> {{number_format($investment->amount)}} <span class="fs-10">BDT</span></span>
                                                        </td>
                                                        <td class="text-center">
                                                            <span class="project-semi-title-3">{{date('d M,Y', strtotime($investment->investment_date))}}</span>
                                                            <br>
                                                            <span>({{ $investment->investment_media == 1 ? 'By wallet' : ($investment->investment_media == 2 ? 'By payment gateway' : 'Unknown') }})</span>
                                                        </td>
                                                        <td class="text-center">
                                                            @can('Pdf InvestmentList')
                                                            {{-- <div class="form-button-action align-items-center">
                                                                <button class="btn btn-primary btn-link btn-md" data-bs-toggle="modal" data-bs-target="#generateInvoiceModal" title="Generate Invoice">
                                                                    <i class="bx bx-receipt bx-tada"></i> Invoice
                                                                </button>
                                                            </div> --}}
                                                            <div>
                                                                <a href="{{route('invoice.pdf', $investment?->invoice_no??0)}}" class="btn btn-info btn-link btn-md" title="View Invoice"><i class='bx bx-printer'></i></a>
                                                                <a href="{{route('invoice.pdf', $investment?->invoice_no??0)}}" download class="btn btn-success btn-link btn-md" title="Download Invoice"><i class='bx bx-download'></i></a>
                                                            </div>
                                                            @endcan
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Generate Invoice Modal -->
<div class="modal fade" id="generateInvoiceModal" tabindex="-1" aria-labelledby="generateInvoiceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="generateInvoiceModalLabel">Generate Investment Invoice</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Investor Name</label>
                            <input type="text" class="form-control" value="Md. Riyazul Islam" readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Investment Date</label>
                            <input type="text" class="form-control" value="15 Jan, 2023" readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Project Name</label>
                            <input type="text" class="form-control" value="Goat Farm Project" readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Investment Amount</label>
                            <input type="text" class="form-control" value="500,000 BDT" readonly>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label">Additional Notes</label>
                            <textarea class="form-control" rows="3" placeholder="Enter any additional notes for the invoice"></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0">
                <div class="modal-button-box">
                    <a href="#" class="cancel-button-1" data-bs-dismiss="modal"><i class="bx bx-x bx-flashing"></i> Cancel</a>
                    <a href="#" class="submit-button-1"><i class="bx bx-printer bx-flashing"></i> Print Invoice</a>
                    <a href="#" class="purchase-button"><i class="bx bx-download bx-flashing"></i> Download PDF</a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
