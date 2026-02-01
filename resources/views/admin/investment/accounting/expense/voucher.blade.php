
               <div class="a5-voucher" style="width: 100%; min-height: 205mm; margin: 0 auto; background: white; padding: 25px 40px; box-sizing: border-box; border: 1px solid #ccc; font-family: 'Roboto', sans-serif; display: flex; flex-direction: column;">
                  <div class="voucher-header" style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #f0f0f0; padding-bottom: 15px; margin-bottom: 20px;">
                     <div class="voucher-logo">
                        <img src="{{ asset('admin/assets/img/Qbit_Logo_Main.png') }}" alt="QBIT Tech Logo" style="width: 200px;">

                     </div>
                     <div class="">
                     </div>
                  </div>
                  <div class="voucher-title-container" style="text-align: center; margin: 10px 0 25px 0;">
                     <div class="voucher-title" style="display: inline-block; background-color: #0B4C8A; color: white; padding: 8px 25px; border-radius: 50px; font-size: 1.1em; font-weight: 500;">
                        Expense / Cash Voucher
                     </div>
                  </div>
                  <div class="voucher-info-section" style="font-size: 13px;">
                     <div class="info-row" style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                        <div class="info-field" style="padding-bottom: 3px; width: 60%;"><b>Employee Name:</b> {{ $expense->expenseBy->team_member_name ?? ''}}</div>
                        <div class="info-field" style="padding-bottom: 3px; width: 35%;"><b>Date:</b> {{ \Carbon\Carbon::parse($expense->transaction_date)->format('d M Y') }}</div>
                     </div>
                     <div class="info-row" style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                        <div class="info-field" style="padding-bottom: 3px; width: 60%;"><b>Designation:</b> {{ $expense->expenseBy->designation->designation_name ?? 'N/A' }}</div>
                        <div class="info-field" style="padding-bottom: 3px; width: 35%;"><b>Employee ID:</b> {{ $expense->expenseBy->member_id ?? '' }}</div>
                     </div>
                     <div class="info-row" style="display: flex; justify-content: space-between; margin-bottom: 0px;">
                        <div class="info-field" style="padding-bottom: 3px; width: 60%;"><b>Department:</b> {{ $expense->expenseBy->department->department_name ?? '' }}</div>
                        <div class="info-field" style="padding-bottom: 3px; width: 35%;"><b>Voucher No:</b> EXP-{{$expense->id}}</div>
                     </div>
                  </div>
                  <div class="voucher-expense-table" style="margin: 15px 0 10px; flex-grow: 1;">
                     <table style="width: 100%; border-collapse: collapse;">
                        <thead style="background-color: #E9ECEF;">
                           <tr>
                              <th style="border: 1px solid #333; padding: 6px 8px; font-size: 13px; text-align: center; font-weight: 500;">Sl</th>
                              <th style="border: 1px solid #333; padding: 6px 8px; font-size: 13px; text-align: center; font-weight: 500;">Purpose of Expense</th>
                              <th style="border: 1px solid #333; padding: 6px 8px; font-size: 13px; text-align: center; font-weight: 500;">Amount</th>
                           </tr>
                        </thead>
                        <tbody>
                           <tr style="height: 150px; vertical-align: top;">
                              <td style="border: 1px solid #333; padding: 6px 8px; font-size: 13px; text-align: center;">01</td>
                              <td style="border: 1px solid #333; padding: 6px 8px; font-size: 13px; text-align: left;">{{$expense->expensetype->name}} </td>
                              <td style="border: 1px solid #333; padding: 6px 8px; font-size: 13px; text-align: right;">{{$expense->expense_amount}}</td>
                           </tr>
                        </tbody>
                        <tfoot>
                           <tr>
                              <td colspan="2" style="padding: 6px 8px; font-size: 13px; text-align: right; font-weight: bold;">Total Amount (in BDT) =</td>
                              <td style="border: 1px solid #333; padding: 6px 8px; font-size: 13px; text-align: left; font-weight: bold;">{{$expense->expense_amount}}</td>
                           </tr>
                        </tfoot>
                     </table>
                  </div>
                  @php
    $type = strtolower($expense->cashandbankaccount->account_type ?? '');
@endphp

<div class="voucher-payment-type" style="font-size: 13px; padding-bottom: 5px;">
    <span style="font-weight: bold; margin-right: 15px;">Payment Type:</span>

    {{-- Cash --}}
    <input type="checkbox" id="v_cash" style="height: 12px;width: 12px;"
        {{ $type === 'cash account' ? 'checked' : '' }}
        {{ $type !== 'cash account' ? 'disabled' : '' }}>
    <label for="v_cash" style="margin-left: 5px; margin-right: 15px;">Cash</label>

    {{-- Mobile Wallet --}}
    <input type="checkbox" id="v_bkash" style="height: 12px;width: 12px;"
        {{ $type === 'mobile wallet' ? 'checked' : '' }}
        {{ $type !== 'mobile wallet' ? 'disabled' : '' }}>
    <label for="v_bkash" style="margin-left: 5px; margin-right: 15px;">Mobile Wallet</label>

    {{-- Bank Transfer --}}
    <input type="checkbox" id="v_bank" style="height: 12px;width: 12px;"
        {{ $type === 'bank account' ? 'checked' : '' }}
        {{ $type !== 'bank account' ? 'disabled' : '' }}>
    <label for="v_bank" style="margin-left: 5px; margin-right: 15px;">Bank Transfer</label>
</div>

                  <div class="voucher-notes-section" style="margin-top: 10px;">
                     <label for="voucher_notes">*Note:</label>
                     <textarea id="voucher_notes" style="width: 100%; height: 70px; border: 1px solid #888; border-radius: 5px; margin-top: 5px; box-sizing: border-box;">{{$expense->expense_for}}</textarea>
                  </div>
                  <div class="voucher-signature-section" style="display: flex; justify-content: space-between; margin-top: auto; padding-top: 100px;">
                     <div class="signature-box" style="width: 15%; border-top: 1px solid #000; padding-top: 5px; text-align: center; font-size: 13px;">Approved By</div>
                     <div class="signature-box" style="width: 15%; border-top: 1px solid #000; padding-top: 5px; text-align: center; font-size: 13px;">Checked By</div>
                     <div class="signature-box" style="width: 15%; border-top: 1px solid #000; padding-top: 5px; text-align: center; font-size: 13px;">Expense By</div>
                  </div>
                  <div class="voucher-footer" style="background-color: rgba(21, 114, 239, 0.1); color: #000; text-align: center; padding: 8px 0; font-size: 0.8em; margin: 10px -40px -25px -40px;">
                     <i style="position: relative;top: 2px;background-color: rgba(27, 132, 255, 0.1);color: rgba(27, 132, 255, 1);align-items: center;justify-content: center;display: inline-flex;width: 20px;height: 20px;border-radius: 5px;margin: 0 10px 0 15px; font-size: 12px;" class='bx bxs-map' ></i>522/B, North Shahjahanpur, Dhaka-1217
                     <i style="position: relative;top: 2px;background-color: rgba(27, 132, 255, 0.1);color: rgba(27, 132, 255, 1);align-items: center;justify-content: center;display: inline-flex;width: 20px;height: 20px;border-radius: 5px;margin: 0 10px 0 15px; font-size: 12px;" class="bx bxs-phone"></i>09639174502
                     <i style="position: relative;top: 2px;background-color: rgba(27, 132, 255, 0.1);color: rgba(27, 132, 255, 1);align-items: center;justify-content: center;display: inline-flex;width: 20px;height: 20px;border-radius: 5px;margin: 0 10px 0 15px; font-size: 12px;" class='bx bxl-whatsapp' ></i>01844674502 
                     <i style="position: relative;top: 2px;background-color: rgba(27, 132, 255, 0.1);color: rgba(27, 132, 255, 1);align-items: center;justify-content: center;display: inline-flex;width: 20px;height: 20px;border-radius: 5px;margin: 0 10px 0 15px; font-size: 12px;" class='bx bx-envelope' ></i>www.qbit-tech.com
                  </div>
               </div>