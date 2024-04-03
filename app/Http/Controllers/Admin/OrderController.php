<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $data ['orders'] =  Order::with(['category', 'subCategory', 'vendor','customer','products'])
        ->where('status', 'Paid')->get();
        // dd($data);
        return view('admin.order.index',$data);
    }

    public function showDetails($id)
    {
        $d_id = decrypt($id);

        $invoices = Order::with(['category', 'subCategory', 'vendor','customer', 'products'])
        ->where('id', $d_id)->first();

        $eachProductPrices = json_decode($invoices->each_product_price, true);

        return view('admin.order.invoice', compact('invoices', 'eachProductPrices'));
    }
}
