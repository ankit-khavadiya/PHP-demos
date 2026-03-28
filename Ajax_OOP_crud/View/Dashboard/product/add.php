<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add category</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        #c_name{
            color: black !important;
        }
        .error{
            color : red;
        }
        .c1{
            border: 2px red ridge;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <?php include 'header.php';?>
        <div class="col-md-12">
            <h1 class = "mt-3">Add Product</h1>
            <div class="card">
                <div class="card-body">
                    <form id="formdata" >
                        <div class="mb-3">
                            <label for="product_name" class="form-label">Product name</label>
                            <input type="text" class="form-control" id="username" name="p_name">
                            <div id="message2" class="text-danger mt-2"></div>
                        </div>
                        <div class="mb-3">
                            <label for="category_name" class="form-label">Category name</label>
                            <select class="form-select" id="category-select" aria-label="Default select example" name="c_name">
                            </select>
                            <div id="message3" class="text-danger mt-2"></div>
                        </div>
                        <div class="mb-3">
                            <label for="formFileMultiple" class="form-label">Multiple files input example</label>
                            <input class="form-control" type="file" accept="image/jpeg,image/png" id="formFileMultiple" name="image_name[]" multiple>
                            <div id="message4" class="text-danger mt-2"></div>
                        </div>
                        <br>
                        <button type="submit" class="btn btn-primary" id="add" name="add">Add category</button>
                    </form>
                    <div id="message" class="text-danger mt-2"></div>
                    <table class="table">
                        <thead>
                        <tr>
                            <th scope="col">id</th>
                            <th scope="col">Product Name</th>
                            <th scope="col">Category Name</th>
                            <th scope="col">Images</th>
                            <th scope="col">action</th>
                        </tr>
                        </thead>
                        <tbody id="tabledata">

                        </tbody>
                    </table>
                    <!-- Modal -->
                    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form id="updateForm" enctype="multipart/form-data">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="exampleModalLabel">Update Product</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>

                                    <div class="modal-body">
                                        <input type="hidden" name="eid" id="eid">
                                        <div class="mb-3">
                                            <label for="ep_name" class="form-label">Product Name</label>
                                            <input type="text" class="form-control" id="ep_name" name="p_name" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="category-select1" class="form-label">Category</label>
                                            <select class="form-select" id="ecategory-select1" name="c_name" required>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label for="formFileMultiple" class="form-label">Upload New Images (optional)</label>
                                            <input class="form-control" type="file" id="formFileMultiple" name="image_name[]" accept="image/jpeg,image/png" multiple>
                                            <p id="existingImages" class="mt-2 text-muted"></p>
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary update">Save changes</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript" src="../../asset/jQuery/jquery.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" ></script>
<script src="../../asset/jquery-validation-1.19.5/dist/jquery.validate.min.js"></script>

<script type="text/javascript">
    $(document).ready(function (){

        // insert data

        $('#formdata').validate({
            rules:{
                p_name:{
                    required:true,
                },
                c_name:{
                    required:true,
                },
                "image_name[]": {
                    required: true,
                }
            },
            messages:{
                p_name: {
                    required: "The product name field is required."
                },
                c_name: {
                    required: "Please select category"
                },
                "image_name[]": {
                    required: "Please select a file",
                }
            },
            submitHandler: function (form, e) {
                e.preventDefault();
                var formData = new FormData(form);
                $.ajax({
                    url: "../../../Controller/productController/addProductController.php",
                    method:"POST",
                    dataType:"json",
                    data:formData,
                    processData:false,
                    contentType:false,
                    success:function (response){
                        if(response.success){
                            $("#message").removeClass('text-danger').addClass('text-success').text(response.message).show();
                            $("#message4, #message2, #message3").hide();
                            $('#formdata')[0].reset();
                            tableload();
                        }
                    }
                    ,
                    error:function (xhr){
                        var errorresponse = JSON.parse(xhr.responseText);
                        if(errorresponse.data===1){
                            $('#message2').removeClass('text-success').addClass('text-danger').text(errorresponse.message).show();
                        }else if(errorresponse.data===2){
                            $('#message3').removeClass('text-success').addClass('text-danger').text(errorresponse.message).show();
                        }else if(errorresponse.data===3){
                            $('#message4').removeClass('text-success').addClass('text-danger').text(errorresponse.message).show();
                        }else {
                            alert(errorresponse.message);
                        }
                        tableload();
                    }
                });
            }
        });


        // upate data

        $('#updateForm').validate({
            rules:{
                p_name:{
                    required:true,
                }
            },messages:{
                p_name: {
                    required: "The product name field is required."
                }
            },
            submitHandler: function (form, e) {
                e.preventDefault();
                var formData = new FormData(form); // Gets all form inputs including hidden eid
                $.ajax({
                    url: "../../../Controller/productController/addProductController.php",
                    type: "POST",
                    data: formData,
                    dataType: "json",
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        if (response.success) {
                            $('#exampleModal').modal('hide');
                            $('#message').removeClass('text-danger').addClass('text-success').text(response.message);
                            $("#message4, #message2, #message3").hide();
                            $('#updateForm')[0].reset();
                            tableload();
                        } else {
                            $('#message2').removeClass('text-success').addClass('text-danger').text(response.message);
                            $("#message4, #message, #message3").hide();
                        }
                    },
                    error: function (xhr) {
                        var errorresponse = JSON.parse(xhr.responseText);
                        alert(errorresponse.message || "Something went wrong during update.");
                    }
                });
            }
        });


        // display data

        function tableload(){
            $.ajax({
                url: "../../../Controller/productController/addProductController.php",
                type: "POST",
                data: { action: "get_products" },
                dataType: "json",
                success: function(response) {
                    console.log(response);
                    if(response.success){
                            var datahtml = "";
                            response.data.forEach(function (item) {
                                datahtml += "<tr>";
                                datahtml += "<td>" + item.id + "</td>";
                                datahtml += "<td>" + item.product_name + "</td>";
                                datahtml += "<td>" + item.category_name + "</td>";
                                var images = item.image.split(",");
                                var imagehtlm = "";
                                images.forEach(function (itemimage) {
                                    imagehtlm += "<image src='../../asset/upload/" + itemimage + "'width='100' height='100'>";
                                });
                                datahtml += "<td>" + imagehtlm + "</td>";
                                datahtml += "<td><button class='btn btn-primary update-btn' data-bs-toggle='modal' data-bs-target='#exampleModal' data-id='" + item.id + "'>Update</button>";
                                datahtml += "<button class='btn btn-danger delete-btn' data-id='" + item.id + "'>Delete</button></td>";
                                datahtml += "</tr>";
                            });
                            $('#tabledata').html(datahtml);
                    }
                },
                error: function (xhr){
                   var errorresponse = JSON.parse(xhr.responseText);
                   alert(errorresponse.message);
                }
            });
        }
        tableload();


        // display category in option tage

        function categoryLoad(){
            $.ajax({
                url: "../../../Controller/productController/addProductController.php",
                type: "POST",
                data: { action: "get_categories" },
                dataType: "json",
                success: function(response) {
                    console.log(response);
                    if(response.success){
                        var datahtml = "";
                        datahtml +="<option value='default' selected disabled>--:please select your category:--</option>";
                        response.data.forEach(function (item){
                            datahtml += "<option value='"+item.id+"'>"+item.name+"</option>";
                        });
                        $('#category-select').html(datahtml);
                        $('#ecategory-select1').html(datahtml);
                    }
                },
                error: function (xhr){
                    var errorresponse = JSON.parse(xhr.responseText);
                    alert(errorresponse.message);
                }
            });
        }
        categoryLoad();


        // delete data

        $(document).on('click', '.delete-btn', function (e){
            e.preventDefault();
            var deleteid = $(this).data('id');
            $.ajax({
                url: "../../../Controller/productController/addProductController.php",
                method: "POST",
                dataType:"json",
                data:{deleteid:deleteid},
                success: function (response) {
                    if (response.success) {
                        $("#message").removeClass('text-danger').addClass('text-success').text(response.message);
                        tableload();
                    }
                },
                error: function(xhr){
                    var errorresponse = JSON.parse(xhr.responseText)
                    alert(errorresponse.message);
                }
            });
        });


        // show specific id data in update modal

        $(document).on('click', '.update-btn', function () {
            var updateid = $(this).data('id');
            $.ajax({
                url: "../../../Controller/productController/addProductController.php",
                method: "POST",
                dataType: 'json',
                data: { updateid: updateid },
                success: function (response) {
                    if (response.success) {
                        var item = response.data[0];
                        $('#eid').val(updateid);
                        $('#ep_name').val(item.product_name);
                        $('#ecategory-select1').val(item.category_id);
                        $('#existingImages').html("Existing Images: <br>" + item.image_name.split(',').map(name => `<img src='../../asset/upload/${name}' width='60' height='60'>`));
                    }
                },
                error: function (xhr) {
                    var errorresponse = JSON.parse(xhr.responseText);
                    alert(errorresponse.message || "Failed to load product details.");
                }
            });
        });
    });
</script>
</body>
</html>
