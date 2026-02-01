 <!--Wallet History-->
 <div id="Wallet-history-modal-{{ $investor->id }}" class="modal fade" tabindex="-1" role="dialog" style="display: none;">
     <div class="modal-dialog modal-dialog-centered">
         <div class="modal-content">
             <div class="card card-round mb-0">
                 <div class="card-header project-details-card-header text-center">
                     <h4 class="project-details-card-header-title">
                         <i class="bx bx-edit bx-tada"></i> Wallet History
                     </h4>
                 </div>
                 <div class="modal-body overflow-y-auto" style="max-height: 300px;">

                     <!-- Header Row -->
                     <div class="d-flex font-weight-bold border-bottom py-2 bg-light">
                         <div style="width: 5%; text-align: center;">#</div>
                         <div style="width: 25%;">Date</div>
                         <div style="width: 20%;">Time</div>
                         <div style="width: 25%;">Deposit Amount</div>
                         <div style="width: 25%;">Status</div>
                     </div>

                     <!-- Data Rows -->
                    @foreach (($investor?->wallet?->walletTransactions ?? collect())->sortByDesc('created_at')->take(10) as $transaction)
                        <div class="d-flex border-bottom py-2 align-items-center">
                            <div style="width: 5%; text-align: center;">{{ $loop->iteration }}</div>
                            <div style="width: 25%;">{{ $transaction->created_at->timezone('Asia/Dhaka')->format('d M, Y') }}</div>
                            <div style="width: 20%;">{{ $transaction->created_at->timezone('Asia/Dhaka')->format('h:i A') }}</div>
                            <div style="width: 25%;">৳ {{ number_format($transaction->amount, 2) }}</div>
                            @if ($transaction->type == 'deposit')
                                <div style="width: 25%;">{{ ucfirst($transaction?->depositRequest?->status) }}</div>
                            @else
                                <div style="width: 25%;">Completed</div>
                            @endif
                        </div>
                    @endforeach

                 </div>
                 <div class="modal-footer border-0">
                     <div class="modal-button-box">
                         <a href="#" class="cancel-button-1" data-bs-dismiss="modal"><i class='bx bx-x bx-flashing'></i>
                             Cancel</a>
                     </div>
                 </div>

             </div>
         </div>
     </div>
 </div>
 </div>
 <!--Wallet History-->
