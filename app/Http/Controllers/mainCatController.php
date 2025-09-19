<?php

namespace App\Http\Controllers;
use App\Models\addProduct;
use App\Models\MainCategory;
use App\Models\subCatModel;
use App\Models\vendorModel;
use App\Models\purchaseOrderMordel;
use App\Models\purchasingModel;
use Illuminate\Http\Request;
class mainCatController extends Controller
{
    public function addMainCat(Request $req)
    {
        $mainCat = new MainCategory;
        $mainCat->cat_name = $req->input('name');
        $mainCat->save();
        return response()->json(['res' => 'Form Submitted']);
    }
    public function showCat()
    {
        $showCat = MainCategory::all();
        return response()->json([
            'showCat' => $showCat
        ]);
    }

    public function addSubCat(Request $req)
    {
        $subCat = new subCatModel;
        $subCat->sub_name = $req->input('sub_name');
        $subCat->mainCat_id = $req->input('mainCat_id');
        $subCat->save();
        return response()->json(['res' => 'Form Submitted']);
    }
    public function SubCatShow()
    {
        $subShow = subCatModel::all();
        return response()->json(['subShow' => $subShow]);
    }

    public function showSubcategory($id)
    {
        $subCat = subCatModel::find($id);
        return view('sub_cat_page', ['result' => $subCat]);
    }

    public function CategoryManage()
    {
        $subShow = subCatModel::all();
        $showCat = MainCategory::all();
        return response()->json([
            'showCat' => $showCat,
            'subShow' => $subShow
        ]);
    }

    public function Add_product(Request $req)
    {

        $req->validate([
            'cname' => 'required|string|max:255',
            'sname' => 'required|string|max:255',
            'iname' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
            'quantity' => 'required|numeric',
            'cquantity' => 'required|numeric',
            'alertquantity' => 'required|numeric',
            'purprice' => 'required|numeric',
            'saleprice' => 'required|numeric',
        ]);


        $addProduct = new addProduct;
        $addProduct->category = $req->input('cname');
        $addProduct->sub_Category = $req->input('sname');
        $addProduct->item_Name = $req->input('iname');
        $addProduct->unit = $req->input('unit');
        $addProduct->quantity = $req->input('quantity');
        $addProduct->convert_quantity = $req->input('cquantity');
        $addProduct->alert_quantity = $req->input('alertquantity');
        $addProduct->purchase_Price = $req->input('purprice');
        $addProduct->sale_price = $req->input('saleprice');

        $addProduct->save();
        return response()->json(['res' => 'Form Submitted']);
    }



    // Add Vendor

    public function AddVendor(Request $req)
    {

        $req->validate([
            'Vname' => 'required|string|max:255',
            'ComName' => 'required|string|max:255',
            'email' => 'required|email|unique:vendors,email',
            'conNo' => 'required|numeric'

        ]);


        $addVendor = new vendorModel;
        $addVendor->vendor_name = $req->input('Vname');
        $addVendor->company_name = $req->input('ComName');
        $addVendor->email = $req->input('email');
        $addVendor->contact = $req->input('conNo');
        $addVendor->save();
        return response()->json(['res' => 'Form Submitted']);
    }


    // show Product

    public function showProduct()
    {
        $product = addProduct::all();
        return response()->json(['product' => $product]);

    }


    // show vendor

    public function showVendor()
    {
        $vendor = vendorModel::all();
        return response()->json(['vendor' => $vendor]);

    }

    public function singleVendor($id)
    {
        $vendor = vendorModel::find($id);

        if ($vendor) {
            return response()->json([
                'email' => $vendor->email,
                'contact' => $vendor->contact,
                'id' => $vendor->id
            ]);
        } else {
            return response()->json(['error' => 'Vendor not found'], 404);
        }
    }

    public function itemName($id)
    {
        $product_id = addProduct::find($id);
        if ($product_id) {
            return response()->json([
                'unit' => $product_id->unit,
                'quantity' => $product_id->quantity,
                'purchase_Price' => $product_id->purchase_Price,
            ]);
        } else {
            return response()->json(['error' => 'Unit not found'], 404);
        }

    }

                // purchasing Controller start here


    public function purchasing(Request $req)
    {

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
        $order->order_number = 'PO-' . strtoupper(substr(uniqid(), 4));

        $order->save();

        foreach ($req->input('category') as $index => $cat) {
            $purchasing = new purchasingModel;
            $purchasing->purchase_order_id = $order->id; // order se link karo
            $purchasing->category = $req->input('category')[$index];  // ab $cat category ka id hoga
            $purchasing->sub_cat = $req->input('subcategory')[$index];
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

    public function viewPurchaseHistory(){
        // $purchasingOrder = purchaseOrderMordel::all();
        // // $productPur = addProduct::all();
        $purchases = purchasingModel::with(['category', 'subCategory', 'item'])->get();
        
        return response()->json($purchases);
   
    }



    // purchasing Controller END here










}


