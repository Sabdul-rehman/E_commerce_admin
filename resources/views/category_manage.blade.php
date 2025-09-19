@extends('dashboard');


@section('content')

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Category ID</th>
                <th>Category Name</th>
                <th>SubCategory ID</th>
                <th>SubCategory Name</th>
                <th>Update</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody id="TableBody">
            <!-- Data will be appended here -->
        </tbody>
    </table>

    <script>
        $(document).ready(function () {
            $.ajax({    
                type: "GET",
                url: '/CategoryManage',
                success: function (data) {
                    let AllCats = data.showCat;
                    let AllSubs = data.subShow;

                    AllCats.forEach(cat => {
                        // Get all subcategories that belong to this category
                        let relatedSubs = AllSubs.filter(sub => sub.mainCat_id === cat.id);

                        if (relatedSubs.length > 0) {
                            relatedSubs.forEach(sub => {
                                $('#TableBody').append(`
                                        <tr>
                                            <td>${cat.id}</td>
                                            <td>${cat.cat_name}</td>
                                            <td>${sub.id}</td>
                                            <td>${sub.sub_name}</td>
                                            <td><button class="btn btn-sm btn-primary">Update</button></td>
                                            <td><button class="btn btn-sm btn-danger">Delete</button></td>
                                        </tr>
                    `);
                            });
                        } else {
                            // If no subcategories exist, still show category
                              $('#TableBody').append(`
                                        <tr>
                                        <td>${cat.id}</td>
                                        <td>${cat.cat_name}</td>
                                        <td colspan="2" class="text-muted">No Subcategories</td>
                                        <td><button class="btn btn-sm btn-primary">Update</button></td>
                                        <td><button class="btn btn-sm btn-danger">Delete</button></td>
                                        </tr>
                                    `);
                        }
                    });
                },
                error: function (e) {
                    console.log("Subcategory Load Error", e);
                }
            });
        });
    </script>


    </table>


@endsection