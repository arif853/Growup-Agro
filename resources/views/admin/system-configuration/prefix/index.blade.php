@extends('layouts.admin')
@section('title','Prefix')
@section('content')
<div class="container">
    <div class="page-inner">
        <style>
            .vertical-btn {
                transform: rotate(90deg);
                transform-origin: right top;
                display: inline-block;
                padding: 5px 35px;
                bottom: -34px !important;
                right: 5px;
            }

            /* Make radio look like checkbox with tick */
            .form-check-input[type="radio"].checkbox-style {
                appearance: none;
                -webkit-appearance: none;
                background-color: #fff;
                border: 1px solid #348101;
                width: 1em;
                height: 1em;
                border-radius: 0.15em;
                display: inline-block;
                position: relative;
                margin-right: 5px;
                cursor: pointer;
                vertical-align: middle;
            }

            .form-check-input[type="radio"].checkbox-style:checked::before {
                content: '✔';
                position: absolute;
                font-size: 0.9em;
                color: #348101;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -55%);
                font-weight: bold;
            }
        </style>

        @foreach ($prefixes as $prefix)
        <div class="row">
            <div class="col-md-12">
                <div class="card card-round">
                    <div class="card-body">
                        <form action="{{ route('system-configuration.prefix.update', $prefix->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-lg-3">
                                    <div class="custom-border-success-1 custom-bg-success-100 rounded">
                                        <div class="card-body p-2">
                                            <a class="align-items-center" data-bs-toggle="collapse" href="#project-head"
                                                role="button" aria-expanded="true" aria-controls="project-head">
                                                <h5 class="p-0 m-0 d-flex align-items-center justify-content-center client-main-title">
                                                    {{ Str::title(str_replace('_', ' ', $prefix->prefix_name)) }}
                                                    <i class="bx bx-badge-check text-success"></i>
                                                </h5>
                                            </a>
                                        </div>
                                        <div class="pt-2 pb-2 card-body client-details-inner">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <label>{{ Str::title(str_replace('_', ' ', $prefix->prefix_name)) }} Prefix</label>
                                                            <button type="button" data-bs-toggle="tooltip" class="btn btn-link btn-success btn-lg">
                                                                <i class="bx bxs-edit"></i>
                                                            </button>
                                                        </div>
                                                        <input type="text" class="form-control custom-input"
                                                            id="prefix_style_{{ $prefix->id }}"
                                                            placeholder="{{ Str::title(str_replace('_', ' ', $prefix->prefix_name)) }} Prefix"
                                                            name="prefix_style"
                                                            value="{{ $prefix->prefix_style }}"
                                                            readonly>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-9 pe-5 ps-0 position-relative">
                                    <div class="custom-border-success-1 rounded">
                                        <div class="card-body p-2">
                                            <a class="align-items-center" data-bs-toggle="collapse" href="#project-head"
                                                role="button" aria-expanded="true" aria-controls="project-head">
                                                <h5 class="p-0 m-0 d-flex align-items-center justify-content-center client-main-title">
                                                    Prefix Configure <i class="bx bx-badge-check text-success ms-1"></i>
                                                </h5>
                                            </a>
                                        </div>

                                        <div class="pt-2 pb-2 card-body client-details-inner">
                                            <div class="row prefix-format-group" data-prefix-id="{{ $prefix->id }}">
                                                <div class="col-md-6">
                                                    <label for="prefix_format">Please Select Prefix Format</label>
                                                    <div class="d-sm-flex align-items-center justify-content-between">
                                                        @php
                                                            $formats = ['CODE-DD-MM-01', 'CODE-MM-01', 'CODE-DDMM-01'];
                                                        @endphp
                                                        @foreach ($formats as $i => $format)
                                                        <div class="form-check me-3">
                                                            <input class="form-check-input checkbox-style"
                                                                type="radio"
                                                                name="prefix_format"
                                                                value="{{ $format }}"
                                                                id="format_{{ $prefix->id }}_{{ $i }}"
                                                                {{ $prefix->prefix_format == $format ? 'checked' : '' }}>
                                                            <label class="form-check-label fs-12 fw-300 text-black-1"
                                                                for="format_{{ $prefix->id }}_{{ $i }}">
                                                                {{ $format }}
                                                            </label>
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="col-sm-2 pe-2">
                                                    <div class="form-group">
                                                        <label for="prefix_code_{{ $prefix->id }}">Prefix Code</label>
                                                        <input type="text" class="form-control custom-input"
                                                            id="prefix_code_{{ $prefix->id }}" name="prefix_code"
                                                            value="{{ $prefix->prefix_code }}">
                                                    </div>
                                                </div>
                                                <div class="col-sm-2 px-2">
                                                    <div class="form-group">
                                                        <label for="separators_{{ $prefix->id }}">Separators</label>
                                                        <input type="text" class="form-control custom-input"
                                                            id="separators_{{ $prefix->id }}" name="separators"
                                                            value="{{ $prefix->separators }}">
                                                    </div>
                                                </div>
                                                <div class="col-sm-2 ps-2">
                                                    <div class="form-group">
                                                        <label for="digit_limit_{{ $prefix->id }}">Digit Limit</label>
                                                        <input type="number" min="1" class="form-control custom-input"
                                                            id="digit_limit_{{ $prefix->id }}" name="digit_limit"
                                                            value="{{ $prefix->digit_limit }}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @can('Update Prefix')
                                        <div class="d-flex align-items-start">
                                            <button type="submit" class="btn btn-primary vertical-btn position-absolute">SUBMIT</button>
                                        </div>
                                        @endcan
                                    </div>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach

    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        function updatePreview(prefixId) {
            var format = $(`.prefix-format-group[data-prefix-id="${prefixId}"] input[name="prefix_format"]:checked`).val();
            var prefixCode = $(`#prefix_code_${prefixId}`).val() || '';
            var separators = $(`#separators_${prefixId}`).val() || '';
            var digitLimit = parseInt($(`#digit_limit_${prefixId}`).val()) || 1;

            // Build the number part with leading zeros based on digit limit
            var numberPart = '1'.padStart(digitLimit, '0'); // e.g. digitLimit=3 -> 001

            var prefixStr = '';
            switch(format) {
                case 'CODE-DD-MM-01':
                    prefixStr = prefixCode + separators + 'DD' + separators + 'MM' + separators + numberPart;
                    break;
                case 'CODE-MM-01':
                    prefixStr = prefixCode + separators + 'MM' + separators + numberPart;
                    break;
                case 'CODE-DDMM-01':
                    prefixStr = prefixCode + separators + 'DD' + 'MM' + separators + numberPart;
                    break;
                default:
                    prefixStr = prefixCode + separators + numberPart;
            }

            // Set the value of the prefix_style input field (readonly text input)
            $(`#prefix_style_${prefixId}`).val(prefixStr);
        }

        // Initial update for all prefixes on page load
        $('.prefix-format-group').each(function() {
            var prefixId = $(this).data('prefix-id');
            updatePreview(prefixId);
        });

        // Event listeners for changes in format, prefix code, separators, digit limit
        $(document).on('change input', `input[name="prefix_format"]`, function() {
            var prefixId = $(this).closest('.prefix-format-group').data('prefix-id');
            updatePreview(prefixId);
        });

        $(document).on('input', `#prefix_code_{{ $prefix->id }}, #separators_{{ $prefix->id }}, #digit_limit_{{ $prefix->id }}`, function() {
            var prefixId = $(this).closest('.prefix-format-group').data('prefix-id');
            updatePreview(prefixId);
        });

        // Because IDs are dynamic per prefix, listen more generally
        $(document).on('input', 'input[id^="prefix_code_"], input[id^="separators_"], input[id^="digit_limit_"]', function() {
            var prefixId = $(this).closest('.prefix-format-group').data('prefix-id');
            updatePreview(prefixId);
        });
    });
</script>
@endpush
