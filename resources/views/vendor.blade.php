@extends('dashboard');


@section('content')

    <table class="table table-hover">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Vendor Name</th>
                <th scope="col">Company Name</th>
                <th scope="col">Email</th>
                <th scope="col">Contact</th>
                <th scope="col">Update</th>
                <th scope="col">Delete</th>
            </tr>
        </thead>
        <tbody id="vendor_body">
            
            <!-- Data will be appended here -->

        </tbody>
    </table>

    <script>
        $(document).ready(function () {
            $.ajax({
                type: "GET",
                url: '/showvendor',
                success: function (data) {
                    let allvendor = data.vendor;
                    if (allvendor.length > 0) {

                        allvendor.forEach(element => {
                            $('#vendor_body').append(`
                                    <tr>
                                           <td>${element.id}</td>
                                           <td>${element.vendor_name}</td>
                                            <td>${element.company_name}</td>
                                            <td>${element.email}</td>
                                            <td>${element.contact}</td>
                                       
                                            <td><button class="btn btn-sm btn-primary">Update</button></td>
                                            <td><button class="btn btn-sm btn-danger">Delete</button></td>
                                    </tr>
                                    `);
                                    });
                           } else {
                                        $('#vendor_body').append(`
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