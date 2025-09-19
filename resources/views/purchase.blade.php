@extends('dashboard')

@section('content')
    <h1 class="mt-2 mb-3"> <u> <b> Purchasing</u>:</b></h1>
    {{-- Row 1 --}}
    <form id="vendor_form">
        @csrf
        <div class="row p-3 mb-3 border  rounded" style="background-color: #e0e0e0;">
            <div class="col-md-3">
                <label for="vendor" class="form-label">Select Vendor:</label>
                <select name="vendor" id="vendor" class="form-select" style="width: 100%;">
                    <option value="">Select</option>

                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Email:</label>
                <input type="text" id="vendor_email" name="vendor_email" class="form-control" placeholder="autofill"
                    readonly>
            </div>
            <div class="col-md-2">
                <label class="form-label">Contact No:</label>
                <input type="text" id="vendor_contact" name="vendor_contact" class="form-control" readonly
                    placeholder="autofill">
            </div>
            <div class="col-md-2">
                <label for="city" class="form-label">DATE:</label>
                <br>
                <input type="date" class="border rounded" id="today_date" name="order_date">
            </div>
            <div class="col-md-2">
                <label class="form-label">ID:</label>
                <input type="text" id="vendor_id" class="form-control" readonly placeholder="autofill" name="vendor_id">
            </div>
        </div>

        <div class="d-flex flex-column gap-3 p-3 mb-3 border rounded " style="background-color: #e0e0e0;">

            <!-- Scrollable Row Area with Padding for Scrollbar -->
            <div id="row-scroll-wrapper" style="overflow-x: auto; padding-bottom: 10px;">
                <div id="row-container" class="d-flex flex-column gap-3" style="min-height: 120px;">
                    <!-- First Row -->
                    <div class="d-inline-flex gap-3 single-row ">
                        <div class="row-label" style="min-width: 100px;">
                            <label class="form-label">Row 1</label>
                        </div>

                        <div style="min-width: 220px;">
                            <label class="form-label">Select Category:</label>
                            <select name="category[]" class="form-select" id="cat">
                                <option value="">Categories</option>
                            </select>
                        </div>
                        <div style="min-width: 220px;">
                            <label class="form-label">Select SubCategory:</label>
                            <select name="subcategory[]" class="form-select" id="subcat">
                                <option value="">SubCategory</option>
                            </select>
                        </div>
                        <div style="min-width: 220px;">
                            <label class="form-label">Select Item Name:</label>
                            <select name="item[]" class="form-select item-select" id="item">
                                <option value="">Item Name</option>
                            </select>
                        </div>
                        <div style="min-width: 180px;">
                            <label class="form-label">Measurement</label>
                            <input type="text" class="form-control measurement" name="measurement[]" readonly>
                        </div>
                        <div style="min-width: 180px;">
                            <label class="form-label">Rate Per Pieces</label>
                            <input type="number" class="form-control rateperpcs" name="rateperpcs[]" readonly>
                        </div>
                        <div style="min-width: 180px;">
                            <label class="form-label">Available Pieces</label>
                            <input type="number" class="form-control pcs" name="pcs[]" readonly>
                        </div>
                        <div style="min-width: 180px;">
                            <label class="form-label">Your Pieces</label>
                            <input type="number" class="form-control userpcs" name="userpcs[]">
                            <span class="error-stock mt-1" style="color:red; font-weight:bold;"></span>
                            <span class="success-stock mt-1" style="color:green; font-weight:bold;"></span>
                        </div>

                        <div style="min-width: 180px;">
                            <label class="form-label">Amount</label>
                            <input type="number" class="form-control amount" name="amount[]" readonly>
                        </div>
                    </div>
                    <br>
                </div>
            </div>

            <!-- Add More Button -->
            <div>
                <button type="button" class="btn btn-primary mt-2" id="add-row">
                    + Add More
                </button>
                <button type="button" class="btn btn-danger mt-2" id="remove-row">
                    - Remove Row
                </button>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <button type="submit" class="btn btn-primary mt-5" id="btn_sub">Buy</button>
            </div>
            <div class="col-md-4 mt-5">
                <label for="city" class="form-label">Grand Total</label>
                <input type="text" readonly class="rounded">
            </div>

        </div>
    </form>

    {{-- Purchasing add data --}}

    <script>

        $(document).ready(function () {
            $('#vendor_form').submit(function (event) {
                event.preventDefault();

                var form = $('#vendor_form')[0];
                var data = new FormData(form);

                $.ajax({
                    type: "POST",
                    url: '/Finalpurchasing',
                    data: data,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },

                    success: function (data) {
                        Swal.fire({
                            title: "Purchase Order Submitted",
                            text: "Your order has been saved successfully!",
                            icon: "success",
                            timer: 3000,
                            timerProgressBar: true,
                            showConfirmButton: false
                        }).then(() => {
                            $('#output').text(data.res);
                            $("#btn_sub").prop("disabled", true);
                            $("#vendor_form")[0].reset();
                            window.open('/Parchasing', "_self");
                        });
                    },
                    error: function (xhr) {
                        $('#Vname_error').text('');
                        $('#ComName_error').text('');
                        $('#email_error').text('');
                        $('#conNo_error').text('');

                        // Example to show validation errors:
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            let errors = xhr.responseJSON.errors;
                            if (errors.name) $('#Vname_error').text(errors.name[0]);
                            if (errors.company_name) $('#ComName_error').text(errors.company_name[0]);
                            if (errors.email) $('#email_error').text(errors.email[0]);
                            if (errors.contact_no) $('#conNo_error').text(errors.contact_no[0]);
                        }
                    }
                });
            });
        });

    </script>

    {{-- showing product --}}
    <script>
        $(document).ready(function () {
            $.ajax({
                type: "GET",
                url: '/showProduct',
                success: function (data) {
                    let productData = data.product;
                    if (productData.length > 0) {
                        productData.forEach(element => {
                            $('#cat').append(`<option value="${element.id}">${element.category}</option>`);
                            $('#subcat').append(`<option va
                            lue="${element.id}">${element.sub_Category}</option>`);
                            $('.item-select').append(`<option value="${element.id}">${element.item_Name}</option>`);
                        });
                    } else {
                        $('#itemName').append(`<option disabled>No products found</option>`);
                    }
                },
                error: function () {
                    alert('Error fetching product data.');
                }
            });

            // Item name change to get unit
            $(document).on("change", '.item-select', function () {
                let row = $(this).closest('.single-row, .cloned-row');
                var item_id = $(this).val();
                if (item_id) {
                    $.ajax({
                        type: "GET",
                        url: `/itemName/${item_id}`,
                        success: function (data) {
                            row.find('input[name="measurement[]"]').val(data.unit);
                            row.find('input[name="pcs[]"]').val(data.quantity);
                            row.find('input[name="rateperpcs[]"]').val(data.purchase_Price);

                        },
                        error: function () {
                            console.log(data); // check if purchase_Price exists
                            row.find('.measurement').val(data.unit);
                            row.find('.pcs').val(data.quantity);
                            row.find('.rateperpcs').val(data.purchase_Price);
                        }
                    });
                } else {
                    row.find('input[name="measurement[]"]').val('');
                    row.find('input[name="pcs[]"]').val('');
                    row.find('input[name="rateperpcs[]"]').val('');
                }
            });
        });


        $(document).on("input", '.userpcs', function () {
            let row = $(this).closest('.single-row, .cloned-row');
            let entered = parseInt($(this).val());
            let available = parseInt(row.find('.pcs').val());
            let rate = parseFloat(row.find('.rateperpcs').val());

            if (!isNaN(entered) && entered > available) {
                row.find('.userpcs').addClass('is-invalid');
                row.find('.amount').addClass('is-invalid');
                row.find('.pcs').addClass('border-danger');
                row.find('.error-stock').text('❌ Out of Stock');
                row.find('.success-stock').text('');
                row.find('.amount').val('');
            } else {
                row.find('.userpcs').removeClass('is-invalid');
                row.find('.amount').removeClass('is-invalid');
                row.find('.userpcs').addClass('border-success');
                row.find('.pcs').removeClass('border-danger');
                row.find('.pcs').addClass('border-success');
                row.find('.error-stock').text('');
                row.find('.success-stock').text('Stock is Available');

                // Calculate amount for this row only
                if (!isNaN(entered) && !isNaN(rate)) {
                    let total = entered * rate;
                    row.find('.amount').val(total);
                } else {
                    row.find('.amount').val('');
                }
            }

            // Update total price for all rows
            let grandTotal = 0;
            $('.amount').each(function () {
                let val = parseFloat($(this).val());
                if (!isNaN(val)) {
                    grandTotal += val;
                }
            });
            $('input[readonly].rounded').val('Rs ' + grandTotal.toFixed(2));
        });

    </script>


    {{-- for Cloning Row --}}
    <script>
        $('#add-row').click(function () {
            let newRow = $('.single-row').first().clone();

            // Clear inputs
            newRow.find('select').val('');
            newRow.find('input').val('');

            // Count total rows after adding
            let totalRows = $('.single-row, .cloned-row').length + 1;

            // Update the row number label
            newRow.find('.row-label label').text('Row ' + totalRows);

            newRow.addClass('mt-3 cloned-row');
            $('#row-container').append(newRow);
        });

        $('#remove-row').click(function () {
            let addedRows = $('.cloned-row')
            if (addedRows.length > 0) {

                addedRows.last().remove();
            }



        })
    </script>



    {{-- script For vendor show in dropdown --}}

    <script>
        $(document).ready(function () {
            $.ajax({
                type: "GET",
                url: '/showvendor',
                success: function (data) {
                    let vendorData = data.vendor;
                    if (vendorData.length > 0) {
                        vendorData.forEach(element => {
                            $('#vendor').append(`

                                                                                     <option value='${element.id}'> ${element.vendor_name} </option>

                                                                                             `);
                        });

                    } else {
                        $('#vendor').append(`<option disabled>No vendors found</option>`);
                    }
                },
                error: function (e) {
                    alert('Error of finding Data');
                }
            })
        })



        // {{-- script For autofill vendor inputes --}}

        $('#vendor').on('change', function () {
            var vendorId = $(this).val();

            if (vendorId) {
                $.ajax({
                    type: "GET",
                    url: `/showvendor/${vendorId}`,
                    success: function (data) {
                        $('#vendor_email').val(data.email);
                        $('#vendor_contact').val(data.contact);
                        $('#vendor_id').val(data.id);
                    },
                    error: function () {
                        $('#vendor_email').val('');
                        $('#vendor_contact').val('');
                        $('#vendor_id').val('');
                        alert('Vendor details not found');
                    }
                })
            } else {
                $('#vendor_email').val('');
                $('#vendor_contact').val('');
                $('#vendor_id').val('');
            }

        })


        // automatic today date
        const today = new Date().toISOString().split('T')[0];
        $('#today_date').val(today);


    </script>



    <script>



    </script>








@endsection