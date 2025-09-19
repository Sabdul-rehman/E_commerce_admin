<x-app-layout>


  <!DOCTYPE html>
  <html lang="en">

  <head>
    <meta charset="UTF-8">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
  </head>

  <body>
    <div class="container-fluid">
      <div class="row min-vh-100">

        <!-- ✅ Sidebar -->
        <nav class="col-md-3 col-lg-2 d-md-block bg-dark sidebar text-white p-3">
          <h4 class="text-white">Admin Panel</h4>
          <ul class="nav flex-column mt-4" id="main_cat">

          </ul>

        </nav>

        <!-- ✅ Page Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
          @yield('content')
          @if (Route::currentRouteName() == 'dashboard')

        <div class="container ">
        <div class="row">
          <div class="col-auto d-flex align-items-center justify-content-between">
          <h4>Add Categories: </h4>
          </div>
          <div class="col-auto">
          <a href="" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">+ Add
            Category</a>

          <a href="" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#AddSubCategory">
            + Add SubCategory</a>
          <a href="" class="btn btn-outline-dark" data-bs-toggle="modal" data-bs-target="#AddProduct">
            + Add Product</a>
          <a href="" class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#AddVendor">
            + Add Vendor</a>
          <span id="output"></span>

          </div>
        </div>
        </div>
      @endif


        </main>

      </div>
    </div>


  </body>

  </html>




  <!-- Modal  Add Vendor  -->
  <div class="modal fade" id="AddVendor" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Add Vendor</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

          {{-- Form --}}

          <form id='vendor_form'>
            @csrf
            <div class="mb-3">
              <label for="Vname" class="form-label">Vendor Name</label>
              <input type="text" class="form-control" id="Vname" name="Vname">
              <small class="text-danger" id="Vname_error"></small>
            </div>
            <div class="mb-3">
              <label for="ComName" class="form-label">Company Name</label>
              <input type="text" class="form-control" id="ComName" name="ComName">
              <small class="text-danger" id="ComName_error"></small>

            </div>
            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input type="email" class="form-control" id="email" name="email">
              <small class="text-danger" id="email_error"></small>

            </div>
            <div class="mb-3">
              <label for="conNo" class="form-label">Contact Number</label>
              <input type="number" class="form-control" id="conNo" name="conNo">
              <small class="text-danger" id="conNo_error"></small>

            </div>


            <button type="submit" class="btn btn-primary" id="btn_sub">Submit</button>
          </form>

        </div>

      </div>
    </div>
  </div>


  <!-- Modal  Add Categories  -->
  <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Insert Category</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

          {{-- Form --}}

          <form id='main_form' method="post">
            @csrf
            <div class="mb-3">
              <label for="name" class="form-label">Category Name</label>
              <input type="text" class="form-control" id="name" name="name">
            </div>


            <button type="submit" class="btn btn-primary" id="btn_sub">Submit</button>
          </form>

        </div>

      </div>
    </div>
  </div>



  <!-- Modal  For Add Product  -->
  <div class="modal fade" id="AddProduct" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Add Product</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

          {{-- Form --}}


          <form id='productForm' method="post">
            @csrf
            {{-- row 1 --}}
            <div class="row">
              <div class="mb-3 col-md-6">
                <label for="cname" class="form-label">Category</label>
                <input type="text" class="form-control" id="cname" name="cname">
              </div>
              <div class="mb-3 col-md-6">
                <label for="sname" class="form-label">Sub Category</label>
                <input type="text" class="form-control" id="sname" name="sname">
              </div>
            </div>
            <div class="mb-6 col-md-6">
              <label for="iname" class="form-label">Item Name</label>
              <input type="text" class="form-control" id="iname" name="iname">
            </div>
            <hr>
            {{-- row 2 --}}
            <div class="row">
              <div class="mb-3 col-md-6">
                <label for="unit" class="form-label">Size Unit</label>
                <input type="text" class="form-control" id="unit" name="unit">
              </div>
              <div class="mb-3 col-md-6">
                <label for="quantity" class="form-label">Quantity (in Selected Unit)</label>
                <input type="text" class="form-control" id="quantity" name="quantity">
              </div>
            </div>
            {{-- row 3 --}}
            <div class="row">
              <div class="mb-3 col-md-6">
                <label for="cquantity" class="form-label">Converted Quantity</label>
                <input type="text" class="form-control" id="cquantity" name="cquantity">
              </div>
              <div class="mb-3 col-md-6">
                <label for="alertquantity" class="form-label">Alert Quantity</label>
                <input type="text" class="form-control" id="alertquantity" name="alertquantity">
              </div>
            </div>
            <hr>
            <div class="row">
              <div class="mb-3 col-md-6">
                <label for="purprice" class="form-label">Purchase Price</label>
                <input type="text" class="form-control" id="purprice" name="purprice">
              </div>
              <div class="mb-3 col-md-6">
                <label for="saleprice" class="form-label">Sale Price</label>
                <input type="text" class="form-control" id="saleprice" name="saleprice">
              </div>
            </div>

            <button type="submit" class="btn btn-primary" id="btn_sub">Submit</button>
          </form>

        </div>

      </div>
    </div>
  </div>



  {{-- add product Script --}}

  <script>

    $(document).ready(function () {

      $("#productForm").submit(function (event) {
        event.preventDefault();
        var form = $("#productForm")[0];
        var data = new FormData(form);
        $.ajax({
          type: "POST",
          url: "{{ route('Add_product') }}",
          data: data,
          processData: false,
          contentType: false,
          success: function (data) {
            Swal.fire({
              title: "Product Added Successfully",
              text: "DO You Want More Product?",
              icon: "success",
              timer: 3000,
              timerProgressBar: true,
              showConfirmButton: false
            }).then(() => {


              $('#output').text(data.res);
              $("#btn_sub").prop("disabled", false);
              $("#productForm")[0].reset();
              window.open('/dashboard', "_self");

            });
          },
          error: function (e) {
            $('#output').text("Submission Error");
            // window.open('/mainCategory', "_self");
            $("#productForm")[0].reset();
          }
        })
      })


    })



  </script>



  <!-- Modal  Add Sub_Categories  -->

  <div class="modal fade" id="AddSubCategory" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Insert Category</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

          {{-- Form --}}

          <form id='sub_form' method="post" action="{{ route('subCat') }}">
            @csrf
            <div class="row">
              <div class=" col-md-6  mb-3">
                <label for="category">Choose a category:</label>
                <select id="category" name="mainCat_id">
                  <option value="">Select</option>

                </select>
                <span id="select_id" class="text-danger d-block"></span>
              </div>
              <div class=" col-md-6 mb-2">
                <label for="name" class="form-label">Sub Category Name:</label>
                <input type="text" class="form-control" id="sub_name" name="sub_name">
                <p id="result" style="color: green"></p>

              </div>
            </div>
            <button type="submit" class="btn btn-primary" id="sub_cat_btn">Submit</button>
          </form>

        </div>

      </div>
    </div>
  </div>


</x-app-layout>

{{-- For SubCategory --}}

<script>

  $(document).ready(function () {

    $("#category").change(function () {
      if ($(this).val() !== "") {
        $('#select_id').text('');
      }
    });

    $("#sub_form").submit(function (event) {
      event.preventDefault();
      if ($("#category").val() === "") {
        $('#select_id').text('Please First Select Category!');
        return;
      }
      let form = $('#sub_form')[0];
      let data = new FormData(form);
      $.ajax({
        type: "POST",
        url: "/subCat",
        data: data,
        processData: false,
        contentType: false,
        success: function (data) {
          Swal.fire({
            title: "Sub Category Added Successfully",
            text: "DO You Want More Sub Categories?",
            icon: "success",
            timer: 3000,
            timerProgressBar: true,
            showConfirmButton: false
          }).then(() => {


            $('#output').text(data.res);
            $("#sub_cat_btn").prop("disabled", false);
            $("#sub_form")[0].reset();
            window.open('/dashboard', "_self");

          });
        },
        error: function (e) {
          $('#output').text("Submission Error");
          // window.open('/mainCategory', "_self");
          $("#sub_form")[0].reset();
        }
      })
    })
  });



</script>



{{-- in Option Showing Main Categories --}}
<script>

  $.ajax({
    type: 'GET',
    url: '/showCat',
    success: function (data) {
      let cat = data.showCat;
      cat.forEach(item => {
        $('#category').append(`<option value='${item.id}'> ${item.cat_name} </option>`);
      });
    }
  });


</script>


{{-- For Show What Category is selected --}}

<script>
  const dropdown = document.getElementById("category");
  const result = document.getElementById("result");

  dropdown.addEventListener("change", function () {
    const selectedValue = dropdown[dropdown.selectedIndex].text;

    if (selectedValue) {
      result.textContent = "You selected: " + selectedValue;
    } else {
      result.textContent = "";
    }
  });
</script>



{{-- main category script --}}

<script>


  $(document).ready(function () {

    $("#main_form").submit(function (event) {
      event.preventDefault();
      var form = $("#main_form")[0];
      var data = new FormData(form);
      $.ajax({
        type: "POST",
        url: "{{ route('mainCat') }}",
        data: data,
        processData: false,
        contentType: false,
        success: function (data) {
          Swal.fire({
            title: "Category Added Successfully",
            text: "DO You Want More Categories?",
            icon: "success",
            timer: 3000,
            timerProgressBar: true,
            showConfirmButton: false
          }).then(() => {


            $('#output').text(data.res);
            $("#btn_sub").prop("disabled", false);
            $("#main_form")[0].reset();
            window.open('/dashboard', "_self");

          });
        },
        error: function (e) {
          $('#output').text("Submission Error");
          // window.open('/mainCategory', "_self");
          $("#main_form")[0].reset();
        }
      })
    })


  })



  // to show categories

  $(document).ready(function () {
    $.ajax({
      type: "GET",
      url: "/showCat",
      success: function (data) {
        console.log(data);

        $('#main_cat').empty();

        // Static item
        $('#main_cat').append(`
        <li class="nav-item">
          <a class="nav-link text-white" href="{{route('dashboard')}}">Dashboard</a>
        </li>
      `);

        // Loop through categories
        if (data.showCat.length > 0) {
          for (let i = 0; i < data.showCat.length; i++) {
            let showCat = data.showCat[i];

            $('#main_cat').append(`
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                ${showCat.cat_name}
              </a>
              <ul class="dropdown-menu dropdown-menu-dark">
                <li class="dropend">
                  <a class="dropdown-item dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false">${showCat.cat_name} Categories</a>
                  <ul class="dropdown-menu dropdown-menu-dark subcat_${showCat.id}">
                  </ul>
                </li>
              </ul>
            </li>
          `);
          }

          // Load subcategories after categories are rendered
          $.ajax({
            type: "GET",
            url: "/subShow",
            success: function (response) {
              console.log(response)
              let subCats = response.subShow;
              subCats.forEach(sub => {
                $(`.subcat_${sub.mainCat_id}`).append(`
                <li><a class="dropdown-item" href="/subcategory-details/${sub.id}">${sub.sub_name}</a></li>
              `);
              });
            },
            error: function (e) {
              console.log("Subcategory Load Error", e);
            }
          });

          // Mouse hover dropdown functionality
          document.querySelectorAll('.dropdown-menu .dropend').forEach(function (dropend) {
            dropend.addEventListener('mouseenter', function () {
              const dropdownToggle = dropend.querySelector('.dropdown-toggle');
              const dropdown = bootstrap.Dropdown.getOrCreateInstance(dropdownToggle);
              dropdown.show();
            });

            dropend.addEventListener('mouseleave', function () {
              const dropdown = bootstrap.Dropdown.getInstance(dropend.querySelector('.dropdown-toggle'));
              if (dropdown) dropdown.hide();
            });
          });
        }

        // Append static links
        $('#main_cat').append(`
                 <li class="nav-item">
                  <a class="nav-link {{ request()->routeIs('category_manage') ? 'active text-primary' : 'text-white' }}" 
                href="{{ route('category_manage') }}">
                Categories Manage
              </a>
            </li>


        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('product') ? 'active text-primary' : 'text-white' }}" 
     href="{{ route('product') }}">Product</a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('vendor') ? 'active text-primary' : 'text-white' }}" 
     href="{{ route('vendor') }}">Vendor</a>
        </li>

 
        
        
       <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Puchasing
              </a>
              <ul class="dropdown-menu dropdown-menu-dark">
                <li class="dropend">
                  <a class="dropdown-item " href="{{route('purchase')}}" >Purchase here </a>
                  <a class="dropdown-item " href="{{route('PurchasingHistory')}}" >Purchasing History</a>
                  </ul>
                </li>
              </ul>
            </li>

       <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Invoices
              </a>
              <ul class="dropdown-menu dropdown-menu-dark">
                <li class="dropend">
                  <a class="dropdown-item " href="{{route('invoice')}}" >invoices </a>
                  <a class="dropdown-item " href="{{route('invoice_history')}}" >invoices History</a>
                  </ul>
                </li>
              </ul>
            </li>

      `);
      },
      error: function (e) {
        console.log("Error", e);
      }
    });
  });

</script>

{{-- vendor Add --}}

<script>
  $(document).ready(function () {
    $("#vendor_form").submit(function (event) {
      event.preventDefault();
      var form = $('#vendor_form')[0];
      var data = new FormData(form);
      $.ajax({
        type: "POST",
        url: "{{route('my_vendor')}}",
        data: data,
        processData: false,
        contentType: false,
       success: function (data) {
          Swal.fire({
            title: "Category Added Successfully",
            text: "DO You Want More Vendor?",
            icon: "success",
            timer: 3000,
            timerProgressBar: true,
            showConfirmButton: false
          }).then(() => {

            $('#output').text(data.res);
            $("#btn_sub").prop("disabled", true);
            $("#vendor_form")[0].reset();
            window.open('/dashboard', "_self");
 
          });
        },
        error: function (xhr) {
          // Sab error pehle hata do
          $('#Vname_error').text('');
          $('#ComName_error').text('');
          $('#email_error').text('');
          $('#conNo_error').text('');

          let errors = xhr.responseJSON.errors;

          if (errors.Vname) {
            $('#Vname_error').text(errors.Vname[0]);
          }
          if (errors.ComName) {
            $('#ComName_error').text(errors.ComName[0]);
          }
          if (errors.email) {
            $('#email_error').text(errors.email[0]);
          }
          if (errors.conNo) {
            $('#conNo_error').text(errors.conNo[0]);
          }
        }




      })
    })

  })

</script>