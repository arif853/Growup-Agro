<?php

namespace App\Http\Controllers\Admin\Ecommerce;

use App\Http\Controllers\Controller;
use App\Models\Ecommerce\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function customerIndex() {
        $customers = Customer::orderBy('id','desc')->get();
        return view('admin.ecommerce.customer.index',compact(
            'customers'
        ));
    }
}
