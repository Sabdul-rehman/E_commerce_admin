@extends('dashboard')

@section('content')

    <div class="border border-gray p-2 rounded-lg" >
        <div class="container-fluid border border-1 border-gray">
            <div class="row align-items-center gy-2"> <!-- gy-2 for vertical spacing on mobile -->
                <div class="col-12 col-md-5">
                    <h6 class="m-2">Entry Time:</h6>
                </div>
                <div class="col-12 col-md-3 d-flex align-items-center">
                    <i class="bi bi-graph-up me-2" style="font-size: 1.6rem; color: #0d6efd;"></i>
                    <h5 class="m-0">Sales</h5>
                </div>
                <div class="col-12 col-md-2 d-flex align-items-center">
                    <h6 class="me-2 m-0">Date</h6>
                    <input type="date" class="form-control form-control-sm">
                </div>
                <div class="col-12 col-md-2  d-flex align-items-center">
                    <h6 class="me-2 ml-5 m-0">Posted</h6>
                    <button class="btn btn-primary btn-sm">Post</button>
                </div>
            </div>
        </div>
        {{-- row 2 --}}

        <div class=" mt-3">
            <div class="row">
                <!-- Left Side (Table style box) -->
                <div class="col-md-4">
                    <div class="border p-2 rounded">
                        <h6 class="mb-2">Invoice Details</h6>
                        <table class="table table-sm table-bordered mb-0">
                            <tbody>
                                <tr>
                                    <th>Invoice No:</th>
                                    <td><input type="text" class="form-control form-control-sm"></td>
                                </tr>
                                <tr>
                                    <th>M.Inv # :</th>
                                    <td><input type="text" class="form-control form-control-sm"></td>
                                </tr>
                                <table class="table table-bordered">
                                    <tr>
                                        <th style="width: 150px;">Customer</th>
                                        <td>
                                            <select class="form-select form-select-sm">
                                                <option selected>Choose Customer</option>
                                                <option value="1">Customer 1</option>
                                                <option value="2">Customer 2</option>
                                                <option value="3">Customer 3</option>
                                            </select>
                                        </td>
                                    </tr>


                                    <tr>
                                        <th style="width: 150px;">File Type: </th>
                                        <td>
                                            <select class="form-select form-select-sm">
                                                <option selected>Choose Customer</option>
                                                <option value="1">Customer 1</option>
                                                <option value="2">Customer 2</option>
                                                <option value="3">Customer 3</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Address: </th>
                                        <td><input type="text" class="form-control form-control-sm"></td>
                                    </tr>
                                    <tr>
                                        <th>Tel# </th>
                                        <td><input type="text" class="form-control form-control-sm"></td>
                                    </tr>
                                    <tr>
                                        <th>Remarks</th>
                                        <td><input type="text" class="form-control form-control-sm"></td>
                                    </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Right Side (for your main table) -->
                <div class="col-md-8">
                    <div class="table-responsive"> <!-- ✅ scrollable wrapper -->
                        <table class="table table-bordered align-middle text-center">
                            <thead class="table-light">
                                <tr>
                                    <th style="min-width: 140px;">WH</th>
                                    <th style="min-width: 120px;">Item ID</th>
                                    <th style="min-width: 200px;">Item</th>
                                    <th style="min-width: 120px;">Price Level</th>
                                    <th style="min-width: 120px;">Sales Price</th>
                                    <th style="min-width: 100px;">Sales Qty</th>
                                    <th style="min-width: 120px;">Retail Price</th>
                                    <th style="min-width: 100px;">Dis. (%)</th>
                                    <th style="min-width: 120px;">Dis. Amt</th>
                                    <th style="min-width: 120px;">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <select class="form-select form-select-sm">
                                            <option selected>Shop</option>
                                            <option>Warehouse</option>
                                        </select>
                                    </td>
                                    <td>
                                        <select class="form-select form-select-sm">
                                            <option selected>198</option>
                                            <option>203</option>
                                            <option>259</option>
                                            <option>11</option>
                                        </select>
                                    </td>
                                    <td>
                                        <select class="form-select form-select-sm">
                                            <option selected>MF 70 L/R</option>
                                            <option>MF 90</option>
                                            <option>MF 125</option>
                                        </select>
                                    </td>
                                    <td>
                                        <select class="form-select form-select-sm">
                                            <option selected>16</option>
                                            <option>18</option>
                                            <option>20</option>
                                        </select>
                                    </td>
                                    <td><input type="number" class="form-control form-control-sm" value="11220.00"></td>
                                    <td><input type="number" class="form-control form-control-sm" value="3"></td>
                                    <td><input type="number" class="form-control form-control-sm" value="11000"></td>
                                    <td><input type="number" class="form-control form-control-sm" value="0.00"></td>
                                    <td><input type="number" class="form-control form-control-sm" value="0"></td>
                                    <td><input type="number" class="form-control form-control-sm" value="33660"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>


            </div>
        </div>
        <hr>
            <div class="container mt-4">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table-responsive">
                            <tr>
                                <th style="color: blue">Sub Total 2 </th>
                                <td><input type="text" class="form-control form-control-sm"></td>
                            </tr>
                            <tr>
                                <th> Advance Tax: </th>
                                <td><input type="text" class="form-control form-control-sm mt-1"></td>
                            </tr>
                        </table>
        
                    </div>
                    <div class="col-md-3">
                        <table class="table-responsive">
                            <tr>
                                <th style="color: blue">Sub Total: </th>
                                <td><input type="text" class="form-control form-control-sm"></td>
                            </tr>
                            <tr>
                                <th> Discount: </th>
                                <td><input type="text" class="form-control form-control-sm mt-1"></td>
                            </tr>
                            <tr>
                                <th> Discount Rs: </th>
                                <td><input type="text" class="form-control form-control-sm mt-1"></td>
                            </tr>
                            <tr>
                                <th> Previous Balance: </th>
                                <td><input type="text" class="form-control form-control-sm mt-1"></td>
                            </tr>
                            <tr>
                                <th> Total Balance: </th>
                                <td><input type="text" class="form-control form-control-sm mt-1"></td>
                            </tr>
        
                        </table>
        
                    </div>
                    <div class="col-md-3">
                        <table class="table-responsive">
                            <tr>
                                <th style="width: 150px;">Reciept Voucher</th>
                                <td>
                                    <select class="form-select form-select-sm">
                                        <option selected>Reciept</option>
                                        <option value="1">Customer 1</option>
                                        <option value="2">Customer 2</option>
                                        <option value="3">Customer 3</option>
                                    </select>
                                </td>
                            </tr>
        
                            <tr>
                                <th> Total Balance: </th>
                                <td><input type="text" class="form-control form-control-sm mt-1"></td>
                            </tr>
                        </table>
                    </div>
                </div>
        
            </div>

    </div>


@endsection