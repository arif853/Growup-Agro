<?php

namespace App\Services;

class PrefixService
{
    public function generatePrefixDynamic($prefix, $latestId)
    {

        $day = now()->format('d');
        $month = now()->format('m');
        $style = $prefix->prefix_style;

        // Fixed prefix (optional)
        $pcf = $prefix->prefix_code ?? '';

        // Date parts
        $day = date('d');
        $month = date('m');
        $ddmm = $day . $month;

        // Correct padded number
        $number = str_pad($latestId + 1, $prefix->digit_limit, '0', STR_PAD_LEFT);
        $number_limit = str_pad(1, $prefix->digit_limit, '0', STR_PAD_LEFT);

        // Replace tokens
        $search = ['PCF', 'DDMM', 'DD', 'MM', $number_limit];
        $replace = [$pcf, $ddmm, $day, $month, $number];

        return str_replace($search, $replace, $style);
    }
}
