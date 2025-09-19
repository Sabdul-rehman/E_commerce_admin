@extends('dashboard')

@section('content')

    <div class="container mt-4 ">

        <h2>Purchasing Data</h2>

        <div class="table-responsive"
            style="overflow-x:scroll; overflow-y:hidden; padding-bottom:10px;   white-space: nowrap;">
            <table class="table table-bordered">
                <thead class="table-dark ">
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Purchase Order Id</th>
                        <th scope="col">Category</th>
                        <th scope="col">Sub Category</th>
                        <th scope="col">Item Name</th>
                        <th scope="col">measurement</th>
                        <th scope="col">Rate per Pcs</th>
                        <th scope="col">Available Pcs</th>
                        <th scope="col">Order Pcs</th>
                        <th scope="col">Amount</th>
                        <th scope="col">Update</th>
                        <th scope="col">Delete</th>
                    </tr>
                </thead>
                <tbody id="purchase_table">
                </tbody>
            </table>
        </div>
    </div>

    <script>

        $(document).ready(function () {
            $.ajax({
                type: "GET",
                url: "/purchasingHistory",
                success: function (data) {
                    let purchases = data;
                    if (purchases.length > 0) {
                        purchases.forEach(item => {
                            $('#purchase_table').append(`<tr>
                                                <td>${item.id}</td>
                                                <td>${item.purchase_order_id}</td>
                                                <td>${item.category ? item.category.cat_name : ''}</td>
                                                <td>${item.sub_cat}</td>
                                                 <td>${item.item ? item.item.item_Name : ''}</td>
                                                <td>${item.measurement}</td>
                                                <td>${item.rate_per_pcs}</td>
                                                <td>${item.available_pcs}</td>
                                                <td>${item.ordered_pcs}</td>
                                                <td>${item.amount}</td>
                                                <td><button class="btn btn-sm btn-primary">Update</button></td>
                                                <td><button class="btn btn-sm btn-danger">Delete</button></td>
                                                </tr>`);
                        });
                    } else {
                        $("#purchase_table").append(`<tr> <td>  Data Not Found </td> </tr> `);
                    }
                }
                , error: function (xhr, status, error) {
                    console.error(xhr.responseText); // console me detailed error
                    alert("Error: " + error); // browser alert with reason
                }





            });

        })


    </script>







@endsection