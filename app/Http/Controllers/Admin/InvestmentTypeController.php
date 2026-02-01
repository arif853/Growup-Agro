<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GrowUp\InvestmentType;
use Illuminate\Http\Request;

class InvestmentTypeController extends Controller
{

    public function store(Request $request)
   {
    $request->validate([
        'investment_type_name' => 'required|string|max:255|unique:investment_types,investment_type_name',
    ]);

    $investmentType = InvestmentType::create([
        'investment_type_name' => $request->investment_type_name,
    ]);

    return response()->json($investmentType);
}
}
