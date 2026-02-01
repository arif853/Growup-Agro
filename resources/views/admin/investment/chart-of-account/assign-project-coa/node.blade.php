@if ($account->is_transaction_head)
    {{-- Render as list item --}}
    <li class="list-group-item ps-4 context-menu-trigger" data-id="{{ $account->id }}" data-name="{{ $account->account_name }}" data-code="{{ $account->account_code }}">
        <a href="#">
            <input class="form-check-input coa-checkbox" type="checkbox" name="chart_of_account_ids[]" value="{{ $account->id }}"
            id="coa-checkbox-{{ $account->id }}">
            {{-- <i class="bi bi-file-earmark-text me-2 text-secondary"></i> --}}
            {{ $account->account_code }} - {{ $account->account_name }}
        </a>
    </li>

@else

    {{-- Render as collapsible accordion item --}}
    <div class="accordion-item border-0">
        <h2 class="accordion-header" id="heading-{{ $account->id }}">
            <button class="accordion-button collapsed py-2 mt-2 context-menu-trigger"
                type="button"
                data-id="{{ $account->id }}"
                data-name="{{ $account->account_name }}"
                data-code="{{ $account->account_code }}"
                data-bs-toggle="collapse"
                data-bs-target="#collapse-{{ $account->id }}"
                aria-expanded="false"
                style="border-bottom: 1px solid #ddd;"
                aria-controls="collapse-{{ $account->id }}">
                {{-- <i class="bi bi-folder2-open me-2 text-success"></i> --}}
                <div class="form-check">
                    <input type="checkbox"
                    class="form-check-input coa-checkbox group-{{ $group['group_id'] }}"
                    id="coa-checkbox-{{ $account->id }}"
                    name="chart_of_account_ids[]"
                    value="{{ $account->id }}">

                {{ $account->account_code }} - {{ $account->account_name }}
            </div>
            </button>
        </h2>

        <div id="collapse-{{ $account->id }}" class="accordion-collapse collapse"
            aria-labelledby="heading-{{ $account->id }}"
            data-bs-parent="#accordion-{{ $account->parent_id ?? 'root' }}">
            <div class="accordion-body ps-4">
                @php
                    $children = $account->childrenRecursive;
                    $hasTransactionHeads = $children->where('is_transaction_head', true);
                    $hasNonTransaction = $children->where('is_transaction_head', false);
                @endphp

                {{-- Transaction Head Children --}}
                @if ($hasTransactionHeads->count())
                    <ul class="list-group list-group-flush mb-2">
                        @foreach ($hasTransactionHeads as $child)
                            @include('admin.investment.chart-of-account.assign-project-coa.node', ['account' => $child])
                        @endforeach
                    </ul>
                @endif

                {{-- Non-Transaction (Nested) Children --}}
                @if ($hasNonTransaction->count())
                    <div class="accordion" id="accordion-{{ $account->id }}">
                        @foreach ($hasNonTransaction as $child)
                            @include('admin.investment.chart-of-account.assign-project-coa.node', ['account' => $child])
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endif

