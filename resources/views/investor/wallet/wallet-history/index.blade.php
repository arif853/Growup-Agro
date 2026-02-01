@extends('layouts.investor')
@section('title','Recharge')
@push('styles')
<link rel="stylesheet" href="{{ asset('admin') }}/assets/css/investor-responsive.css">
@endpush
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="card-title"><i class="bx bx-history"></i> Wallet Transaction History</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover basic-datatables responsive-table">
                                <thead class="bg-light">
                                    <tr>
                                        <th>SL</th>
                                        <th class="w-25">Transaction Info</th>
                                        <th class="w-25 text-center">Amount</th>
                                        <th class="w-10 text-center">Status</th>
                                        {{-- <th class="w-10">Actioned By</th> --}}
                                        <th class="w-20 text-center">Note</th>
                                        <th class="w-10 text-center">Invoice</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @if ($transactions->count() > 0)
                                        @foreach ($transactions as $key => $transaction)
                                            <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td>
                                                    @if ($transaction->trx_id)
                                                    <strong>ID:</strong> {{ $transaction->trx_id }}<br>
                                                    @endif
                                                    <strong>Type:</strong> {{ ucfirst($transaction->type) }}<br>
                                                    <strong>Date:</strong> {{ $transaction->created_at->format('d M Y h:i A') }}
                                                </td>
                                                <td>
                                                    <strong>Direction:</strong>
                                                    {{ $transaction->direction == 'in' ? 'Credit' : 'Debit' }}<br>
                                                    <strong>Amount:</strong> {{ number_format($transaction->amount, 2) }} BDT
                                                </td>
                                                <td class="text-center">
                                                    @php
                                                        if ($transaction->type == 'deposit' && $transaction->depositRequest) {
                                                            $status = strtolower($transaction->depositRequest->status);
                                                        } elseif ($transaction->type == 'withdraw' && $transaction->withdrawRequest) {
                                                            $status = strtolower($transaction->withdrawRequest->status);
                                                        } else {
                                                            $status = 'completed';
                                                        }

                                                        $statusBadge = [
                                                            'pending'   => ['icon' => 'bx bx-time',         'class' => 'badge bg-warning text-white'],
                                                            'approved'  => ['icon' => 'bx bx-check-double', 'class' => 'badge bg-success text-white'],
                                                            'rejected'  => ['icon' => 'bx bx-x-circle',     'class' => 'badge bg-danger text-white'],
                                                            'completed' => ['icon' => 'bx bx-check',        'class' => 'badge bg-info text-white'],
                                                        ][$status] ?? ['icon' => 'bx bx-help-circle', 'class' => 'badge bg-secondary text-white'];
                                                    @endphp

                                                    <span class="{{ $statusBadge['class'] }} d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill" style="font-size: 13px;">
                                                        <i class="{{ $statusBadge['icon'] }}"></i>
                                                        <span class="text-capitalize">{{ $status }}</span>
                                                    </span>
                                                </td>

                                                <td>
                                                    {{ $transaction->note ?: '---' }}
                                                </td>
                                                <td data-label="Actions">
                                                    @if ($transaction->type == 'withdraw' && $transaction->withdrawRequest->old_db==1)
                                                        {{-- <span class="text-danger">Invoice not available</span> --}}
                                                        @php continue; @endphp

                                                    @endif
                                                    <a href="{{route('invoice.pdf', $transaction->invoice_no??0)}}" class="btn btn-info btn-link btn-md" title="View Invoice"><i class='bx bx-printer'></i></a>
                                                    <a href="{{route('invoice.pdf', $transaction->invoice_no??0)}}" download class="btn btn-success btn-link btn-md" title="Download Invoice"><i class='bx bx-download'></i></a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
    </div>
</div>

@endsection

@push('scripts')

@endpush
