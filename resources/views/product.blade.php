@extends('dashboard');


@section('content')

    <table class="table table-hover">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Category</th>
                <th scope="col">Sub Category</th>
                <th scope="col">Item Name</th>
                <th scope="col">Unit</th>
                <th scope="col">Quantity</th>
                <th scope="col">Converted Quantity</th>
                <th scope="col">Alert Quantity</th>
                <th scope="col">Purchase Price</th>
                <th scope="col">Sale Price</th>
                <th scope="col">Update</th>
                <th scope="col">Delete</th>
            </tr>
        </thead>
        <tbody id="product_body">
            
            <!-- Data will be appended here -->

        </tbody>
    </table>

    <script>
        $(document).ready(function () {
            $.ajax({
                type: "GET",
                url: '/showProduct',
                success: function (data) {
                    let allproduct = data.product;
                    if (allproduct.length > 0) {

                        allproduct.forEach(element => {
                            $('#product_body').append(`
                                    <tr>
                                           <td>${element.id}</td>
                                           <td>${element.category}</td>
                                            <td>${element.sub_Category}</td>
                                            <td>${element.item_Name}</td>
                                            <td>${element.unit}</td>
                                            <td>${element.quantity}</td>
                                            <td>${element.convert_quantity}</td>
                                            <td>${element.alert_quantity}</td>
                                            <td>${element.purchase_Price}</td>
                                            <td>${element.sale_price}</td>  
                                            <td><button class="btn btn-sm btn-primary">Update</button></td>
                                            <td><button class="btn btn-sm btn-danger">Delete</button></td>
                                    </tr>
                                    `);
                                    });
                           } else {
                                        $('#product_body').append(`
                                        <tr>
                                            <td>No data Found</td>
                                        </tr>
                                            `);
                    }
                },
                error: function (e) {

                }

            });
        })



    </script>





@endsection