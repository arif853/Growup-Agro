@extends('layouts.investor')
@section('title','Recharge Funds')
@push('styles')
<link rel="stylesheet" href="{{ asset('admin') }}/assets/css/investor-responsive.css">
@endpush
@section('content')
<div class="container">
   <div class="page-inner">
      <div class="row">
         <div class="col-md-12">

            <div class="card mt-4">
               <div class="card-header">
                  <h4 class="card-title">Recharge History</h4>
               </div>
               <div class="card-body">
                  <div class="table-responsive">
                     <table class="table table-striped basic-datatables responsive-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Date</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th class="text-center">Status</th>
                                <th>Note</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($deposits as $key => $deposit)
                                <tr>
                                    {{-- 2. Add a 'data-label' to each cell corresponding to its header --}}
                                    <td data-label="#">{{$key+1}}</td>
                                    <td data-label="Date">{{ $deposit->created_at->format('d M Y') }}</td>
                                    <td data-label="Amount">{{ number_format($deposit->amount, 2) }} BDT</td>
                                    <td data-label="Method">
                                        @if($deposit->payment_method == 'bank')
                                            Bank Transfer
                                        @elseif($deposit->payment_method == 'bkash')
                                            BKash
                                        @elseif($deposit->payment_method == 'nagad')
                                            Nagad
                                        @elseif($deposit->payment_method == 'rocket')
                                            Rocket
                                        @elseif($deposit->payment_method == 'shurjopay')
                                            Shurjo Pay
                                        @endif
                                    </td>
                                    <td data-label="Status" class="text-center">
                                        @php
                                            $status = strtolower($deposit->status);
                                            $statusBadge = [
                                                'pending'  => ['icon' => 'bx bx-time',         'class' => 'badge bg-warning text-white'],
                                                'approved' => ['icon' => 'bx bx-check-circle', 'class' => 'badge bg-success text-white'],
                                                'rejected' => ['icon' => 'bx bx-x-circle',     'class' => 'badge bg-danger text-white'],
                                            ][$status] ?? ['icon' => 'bx bx-help-circle', 'class' => 'badge bg-secondary text-white'];
                                        @endphp

                                        <span class="{{ $statusBadge['class'] }} d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill" style="font-size: 13px;">
                                            <i class="{{ $statusBadge['icon'] }}"></i>
                                            <span class="text-capitalize">{{ $status }}</span>
                                        </span>
                                    </td>

                                    <td data-label="Note">
                                        @if($deposit->note)
                                            {{ $deposit->note }}
                                        @else
                                            ---
                                        @endif
                                    </td>
                                    <td data-label="Action">
                                        <a href="{{ $deposit?->walletTransaction?->invoice_no ? route('invoice.pdf', $deposit->walletTransaction->invoice_no) : 'javascript:void(0)' }}" class="btn btn-info btn-link btn-md" title="View Invoice"><i class='bx bx-printer'></i></a>
                                        <a href="{{ $deposit?->walletTransaction?->invoice_no ? route('invoice.pdf', $deposit->walletTransaction->invoice_no) : 'javascript:void(0)' }}" download class="btn btn-success btn-link btn-md" title="Download Invoice"><i class='bx bx-download'></i></a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">No recharge history found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>

@endsection

@push('scripts')

@endpush
