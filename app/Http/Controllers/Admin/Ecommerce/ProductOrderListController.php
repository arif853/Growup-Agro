<?php

namespace App\Http\Controllers\Admin\Ecommerce;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Ecommerce\ProductOrder;

class ProductOrderListController extends Controller
{
    public function orderListIndex() {
        $orders = ProductOrder::orderBy('id','desc')->with('customer')->get();
        return view('admin.ecommerce.order.index',compact(
            'orders'
        ));
    }
}
