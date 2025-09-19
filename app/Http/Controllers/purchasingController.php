<?php

namespace App\Http\Controllers;

use App\Models\purchaseOrderMordel;
use App\Models\purchasingModel;
use Illuminate\Http\Request;

class purchasingController extends Controller
{
    public function purchasing(Request $req){

        $req->validate([
            'vendor_id' => 'required|integer',
            'order_date' => 'required|date',
            'category.*' => 'required',
            'subcategory.*' => 'required',
            'item.*' => 'required',
            'measurement.*' => 'required',
            'rateperpcs.*' => 'required|numeric',
            'pcs.*' => 'required|numeric',
            'userpcs.*' => 'required|numeric',
            'amount.*' => 'required|numeric',
        ]);
        

        $order = new purchaseOrderMordel();
        $order->vendor_id = $req->input('vendor_id');   // vendor select hoga
        $order->order_date = $req->input('order_date');
            // Auto-generate order number
        $order->order_number = 'PO-' . strtoupper(substr(uniqid(),4));

        $order->save();

        foreach ($req->input('category') as $index => $cat) {
            $purchasing = new purchasingModel;
            $purchasing->purchase_order_id = $order->id; // order se link karo
            $purchasing->category = $cat;
            $purchasing->subcategory = $req->input('subcategory')[$index];
            $purchasing->item_name = $req->input('item')[$index];
            $purchasing->measurement = $req->input('measurement')[$index] ?? '';
            $purchasing->rate_per_pcs = $req->input('rateperpcs')[$index] ?? 0;
            $purchasing->available_pcs = $req->input('pcs')[$index] ?? 0;
            $purchasing->ordered_pcs = $req->input('userpcs')[$index] ?? 0;
            $purchasing->amount = $req->input('amount')[$index] ?? 0;
            
            $purchasing->save();
        }
        

    
        return response()->json(['res' => 'Form Submitted']);

    }
}
