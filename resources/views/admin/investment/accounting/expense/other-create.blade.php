@extends('layouts.admin')
@section('title','Other Expenses')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-md-12">
                <form action="{{ route('expenses.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card">
                        <div class="card-header project-details-card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="project-details-card-header-title"><i class='bx bx-edit bx-tada'></i>Create Other Expense</h4>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                       <label>Expense Category</label><br>
                                       <div class="d-flex">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="expense_category" id="domain" value="domain" checked>
                                                <label class="form-check-label" for="domain">Domain</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="expense_category" id="hosting_server" value="hosting_server">
                                                <label class="form-check-label" for="hosting_server">Hosting Server</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="expense_category" id="item" value="item">
                                                <label class="form-check-label" for="item">Item</label>
                                            </div>
                                       </div>

                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="expense_type">Expense Type <span class="text-danger">*</span></label>
                                        <select name="expense_type" class="form-select form-control custom-input select2" id="expense_type" placeholder="Expense Type" required>
                                            <option value="" disabled selected>--Select--</option>
                                            @foreach ($chart_of_accounts as $chart_of_account)
                                            <option value="{{ $chart_of_account->id }}">{{ $chart_of_account->account_name.' ('.$chart_of_account->account_id.')' }}</option>
                                            @endforeach
                                        </select>
                                        @error('expense_type') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="account">Cash/Bank Account<span class="text-danger">*</span></label>
                                        <select name="account" class="form-select form-control custom-input select2" id="account" placeholder="Cash/Bank Account" required>
                                            <option value="" disabled selected>--Select--</option>
                                            @foreach ($cash_and_bank_accounts as $cash_and_bank_account)
                                            <option value="{{ $cash_and_bank_account->id }}">{{ $cash_and_bank_account->cash_or_bank_account_name }}</option>
                                            @endforeach
                                        </select>
                                        @error('account') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label>Transaction Date <span class="text-danger">*</span></label>
                                        <input name="transaction_date" type="text" class="form-control custom-input datepicker" id="transaction_date" placeholder="Transaction Date" required>
                                        @error('transaction_date') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="expense_for">Expense For <span class="text-danger">*</span></label>
                                        <input name="expense_for" type="text" class="form-control custom-input" id="expense_for" placeholder="Expense For" required>
                                        @error('expense_for') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <!-- Expense By -->
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="expense_by">Expense By</label>
                                        <input name="expense_by" type="text" class="form-control custom-input" id="expense_by" placeholder="Expense By">
                                        @error('expense_by') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="purchase_from">Purchase From<span class="text-danger">
                                                *</span></label>
                                                <button type="button" class="float-end btn btn-secondary btn-xs mb-1" id="addSupplierBtn" data-bs-toggle="modal" data-bs-target="#addPurchaseFromModal" ><i class="bx bx-plus"></i></button>
                                                @include('admin.system-configuration.instant.purchase-from-modal')
                                        <div class="input-group">
                                            <select name="purchase_from" class="form-select form-control custom-input select2" id="purchase_from" placeholder="Purchase From" required>
                                                    <option value="" disabled selected>--Select--</option>
                                                @foreach($purchaseFroms as $purchaseFrom)
                                                    <option value="{{ $purchaseFrom->id }}">{{ $purchaseFrom->supplier_name }}</option>
                                                @endforeach
                                            </select>

                                        </div>

                                        @error('purchase_from') <span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="purchase_price">Purchase Price</label>
                                        <input name="purchase_price" type="text" class="form-control"
                                            id="purchase_price" placeholder="Purchase Price" readonly>
                                        @error('purchase_price') <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="document">Documents Upload</label>
                                        <input type="file" name="document[]" class="form-control custom-input" id="document" onchange="previewFiles()" multiple>
                                        @error('document') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-sm-8">
                                    <div class="form-group">
                                        <label for="description">Description</label>
                                        <textarea name="description" class="form-control custom-input" id="description"> </textarea>
                                        @error('description') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="document">Preview Document Names</label>
                                        <ul id="fileNamePreview">
                                            <li>No files selected</li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="table-responsive mt-5">
                                    <table class="invoice-table table table-borderless table-nowrap mb-0">
                                        <thead class="align-middle">
                                            <tr class="table-active">
                                                <th scope="col" style="width: 4%;">#</th>
                                                <th scope="col" style="width: 40%;" id="header_name"></th>
                                                <th scope="col" style="width: 10%;">Currency</th>
                                                <th scope="col" style="width: 12%;">Amount</th>
                                                <th scope="col" style="width: 5%;">Quantity</th>
                                                <th scope="col" style="width: 12%;">Rate</th>
                                                <th scope="col" style="width: 12%;">Total Amount</th>
                                                <th scope="col" style="width: 5%;">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="newlink" class="border-0">
                                            {{-- dynamic --}}
                                        </tbody>
                                        <tbody>
                                            <tr class="product">
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td class="product-removal text-end">
                                                    <a class="relode-button btn-success text-white" id="addRow"><i class='bx bx-plus'></i></a>
                                                </td>

                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <!-- Price Summary Section -->
                                <div class="col-md-6 ms-auto">
                                    <div class="price-summery">
                                        <ul>
                                            <li>
                                                <h5 class="invoice-price-title-1">Total (ex VAT & tax)</h5>
                                            </li>
                                            <li>
                                                <div class="form-group">
                                                    <input type="text" class="form-control custom-input" id="total_ex_vat" placeholder="0.00 BDT" readonly>
                                                </div>
                                            </li>
                                        </ul>
                                        <ul>
                                            <li>
                                                <h5 class="invoice-price-title-1">VAT & tax (%)</h5>
                                            </li>
                                            <li>
                                                <div class="form-group">
                                                    <input name="vat_tax" type="number" step="0.1" min="0" value="0" class="form-control custom-input" id="vat_tax" placeholder="VAT & Tax Percentage">
                                                </div>
                                            </li>
                                        </ul>
                                        <ul>
                                            <li>
                                                <h5 class="invoice-price-title-1">Total (inc. VAT & tax)</h5>
                                            </li>
                                            <li>
                                                <div class="form-group">
                                                    <input type="text" class="form-control custom-input" id="total_inclusive" placeholder="0.00 BDT" readonly>
                                                </div>
                                            </li>
                                        </ul>
                                        <ul>
                                            <li>
                                                <h5 class="invoice-price-title-1">Discount (Amount)</h5>
                                            </li>
                                            <li>
                                                <div class="form-group">
                                                    <input name="discount" type="number" class="form-control custom-input" id="discount" placeholder="Discount Amount" value="0" min="0">
                                                </div>
                                            </li>
                                        </ul>
                                        <ul>
                                            <li>
                                                <h5 class="invoice-price-title-1">Total Purchase Amount</h5>
                                            </li>
                                            <li>
                                                <div class="form-group">
                                                    <input type="text" class="form-control custom-input" id="total_purchase_amount" placeholder="0.00 BDT" readonly>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="hstack gap-2 justify-content-end py-3 px-3">
                            <button type="submit" id="" class="submit-button-1"><i class='bx bx-upload bx-flashing'></i>Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
{{-- expense category radio --}}
<script>
    $(document).ready(function() {
    function updatePlaceholder() {
        if ($('#flexRadioDefault1').is(':checked')) {
            $('#name').attr('placeholder', 'Domain Name');
            $('#header_name').text('Domain Name');
        } else if ($('#flexRadioDefault2').is(':checked')) {
            $('#name').attr('placeholder', 'Hosting Server Name');
            $('#header_name').text('Hosting Server Name');
        } else if ($('#flexRadioDefault3').is(':checked')) {
            $('#name').attr('placeholder', 'Item Name');
            $('#header_name').text('Item Name');
        }
    }
    updatePlaceholder();
    $('input[name="expense_category"]').change(function() {
        updatePlaceholder();
    });
});
</script>
{{-- expense category radio --}}
{{-- document preview --}}
<script>
    function previewFiles() {
        var fileInput = $('#document')[0];
        var fileNamePreview = $('#fileNamePreview');
        fileNamePreview.empty();
        if (fileInput.files.length === 0) {
            fileNamePreview.append('<li>No files selected</li>');
        } else {
            $.each(fileInput.files, function(index, file) {
                fileNamePreview.append('<li>' + file.name + '</li>');
            });
        }
    }
</script>
{{-- document preview --}}
{{-- domain purchase calculation start --}}
{{-- <script>
    $(document).ready(function () {
    function calculateTotals() {
        var currencyAmount = parseFloat($('#currency_amount').val()) || 0;
        var quantity = parseFloat($('#quantity').val()) || 0;
        var currencyRate = parseFloat($('#currency_rate').val()) || 0;
        var vatTaxPercentage = parseFloat($('#vat_tax').val()) || 0;
        var discountAmount = parseFloat($('#discount').val()) || 0;
        var totalAmount = currencyAmount * quantity * currencyRate;
        $('#total_amount').val(totalAmount.toFixed(2));
        var vatTax = totalAmount * (vatTaxPercentage / 100);
        var totalInclusive = totalAmount + vatTax;
        $('#total_inclusive').val(totalInclusive.toFixed(2));
        var totalPurchaseAmount = totalInclusive - discountAmount;
        $('#total_purchase_amount').val(totalPurchaseAmount.toFixed(2));
        $('#purchase_price').val(totalPurchaseAmount.toFixed(2));
        $('#total_ex_vat').val(totalAmount.toFixed(2));
    }

    $('#currency_amount, #quantity, #currency_rate, #discount, #vat_tax').on('input', function () {
        calculateTotals();
    });

    calculateTotals();
});

</script> --}}
{{-- domain purchase calculation end --}}
<script>
    $(document).ready(function () {
    let rowCount = 0;  // Start with the first row already present

    // Function to calculate totals
    function calculateTotals() {
        let totalAmount = 0;

        // Loop through each row and calculate the total for each one
        $('#newlink .product').each(function () {
            let currencyAmount = parseFloat($(this).find('.currency_amount').val()) || 0;
            let quantity = parseFloat($(this).find('.quantity').val()) || 0;
            let currencyRate = parseFloat($(this).find('.currency_rate').val()) || 0;
            let rowTotal = currencyAmount * quantity * currencyRate;
            totalAmount += rowTotal;

            $(this).find('.total_amount').val(rowTotal.toFixed(2));  // Update row total
        });

        // VAT & tax calculation
        let vatTaxPercentage = parseFloat($('#vat_tax').val()) || 0;
        let vatTax = totalAmount * (vatTaxPercentage / 100);
        let totalInclusive = totalAmount + vatTax;
        $('#total_inclusive').val(totalInclusive.toFixed(2));

        // Discount calculation
        let discountAmount = parseFloat($('#discount').val()) || 0;
        let totalPurchaseAmount = totalInclusive - discountAmount;
        $('#total_purchase_amount').val(totalPurchaseAmount.toFixed(2));
        $('#purchase_price').val(totalPurchaseAmount.toFixed(2));
        // Update total ex VAT
        $('#total_ex_vat').val(totalAmount.toFixed(2));
    }

    $('body').on('input', '.currency_amount, .quantity, .currency_rate, #vat_tax, #discount', function () {
        calculateTotals();
    });

    // Function to append new rows
    function appendNewRow() {
        if (rowCount >= 5) {
            Swal.fire({
                icon: 'warning',
                title: 'Maximum Limit Reached',
                text: 'You can only add maximum of 5 rows at a time.',
                confirmButtonText: 'OK',
                confirmButtonColor: '#3085d6',
            });
            return;
        }

        rowCount++;

        // Get the current selected radio button and set the placeholder accordingly
        let selectedType = $('input[name="expense_category"]:checked').val();
        let placeholderText = '';

        if (selectedType === 'domain') {
            placeholderText = 'Domain Name';
        } else if (selectedType === 'hosting_server') {
            placeholderText = 'Hosting Server Name';
        } else {
            placeholderText = 'Item Name';
        }

        // Add new row with unique IDs for inputs and correct placeholder
        var newRow = `
            <tr id="${rowCount}" class="product border-0">
                <th scope="row" class="product-id">${rowCount}</th>
                <td class="text-start">
                    <div class="form-group">
                        <input name="name[]" type="text" class="form-control custom-input" id="name_${rowCount}" placeholder="${placeholderText}" required>
                    </div>
                </td>
                <td>
                    <div class="form-group">
                        <select name="currency[]" class="form-select form-control custom-input" id="currency_${rowCount}">
                            <option value="BDT">BDT</option>
                            <option value="USD">USD</option>
                            <option value="INR">INR</option>
                        </select>
                    </div>
                </td>
                <td>
                    <div class="form-group">
                        <input name="amount[]" min="0" type="number" class="form-control custom-input currency_amount" id="currency_amount_${rowCount}" placeholder="Amount" required>
                    </div>
                </td>
                <td>
                    <div class="form-group">
                        <input name="qty[]" min="1" type="number" class="form-control custom-input quantity" id="quantity_${rowCount}" placeholder="Qty" value="1" required>
                    </div>
                </td>
                <td>
                    <div class="form-group">
                        <input name="rate[]" min="1" value="1" type="number" class="form-control custom-input currency_rate" id="currency_rate_${rowCount}" placeholder="Rate" required>
                    </div>
                </td>
                <td class="text-end">
                    <div class="form-group">
                        <input type="number" class="form-control custom-input total_amount" id="total_amount_${rowCount}" placeholder="Total Amount" readonly>
                    </div>
                </td>
                <td class="product-removal text-end">
                    <a class="relode-button removeRow btn-danger text-light"><i class='bx bx-minus'></i></a>
                </td>
            </tr>
        `;

        $('#newlink').append(newRow);

        $(`#currency_amount_${rowCount}, #quantity_${rowCount}, #currency_rate_${rowCount}`).on('input', function () {
            calculateTotals();
        });
    }

    // Function to remove rows
    $('body').on('click', '.removeRow', function () {
        $(this).closest('tr').remove();
        rowCount--;
        calculateTotals();
    });

    // Add first row when the page loads
    appendNewRow();

    // Add new row on clicking the "+" button
    $('body').on('click', '#addRow', function () {
        appendNewRow();
    });

    // Change placeholders based on radio selection
    $('input[name="expense_category"]').on('change', function () {
        let selectedType = $('input[name="expense_category"]:checked').val();
        let placeholderText = '';
        if (selectedType === 'domain') {
            placeholderText = 'Domain Name';
        } else if (selectedType === 'hosting_server') {
            placeholderText = 'Hosting Server Name';
        } else {
            placeholderText = 'Item Name';
        }
        $('#newlink .product input[name^="name"]').each(function () {
            $(this).attr('placeholder', placeholderText);
        });
    });


    // Initialize calculation and radio button behavior
    calculateTotals();
});
</script>

@endpush
