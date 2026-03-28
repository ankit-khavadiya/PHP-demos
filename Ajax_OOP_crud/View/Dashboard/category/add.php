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
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <?php include 'header.php';?>
        <div class="col-md-12">
            <h1 class = "mt-3">Add Category</h1>
            <div class="card">
                <div class="card-body">
                    <form id="formdata">
                        <div class="mb-3">
                            <label for="category_name" class="form-label">Category name</label>
                            <input type="text" class="form-control" id="c_name" name="c_name">
                            <div id="message" class="text-danger mt-2"></div>
                        </div
                        <br>
                        <button type="add_category" class="btn btn-primary" id="add" name="add">Add category</button>
                    </form>
                    <div id="message2" class="text-danger mt-2"></div>
                    <table class="table">
                        <thead>
                        <tr>
                            <th scope="col">id</th>
                            <th scope="col">Category Name</th>
                            <th scope="col">action</th>
                        </tr>
                        </thead>
                        <tbody id="table-data">

                        </tbody>
                    </table>
                    <!-- Modal -->
                    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content" id="eformdata">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>

                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class='modal-body'>
                                    <form method='post' id='eformdata'>
                                        <div class='mb-3'>
                                            <label for='category_name' class='form-label'>Category name</label>
                                            <input type='text' class='form-control' id='ec_name' name='ec_name'  required>
                                            <input type='hidden' name='eid' id='eid'>
                                            <div id="message1" class="text-danger mt-2"></div>
                                        </div>
                                        <br>
                                    </form>
                                </div>
                                <div class='modal-footer'>
                                    <button type='button' class='btn btn-secondary' data-bs-dismiss='modal'>Close</button>
                                    <button type='button' class='btn btn-primary update' >Save changes</button>
                                </div>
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

        $("#formdata").validate({
            rules:{
                c_name:{
                    required:true,
                }
            },
            messages:{
                c_name: {
                    required: "Please enter category name"
                }
            },
            submitHandler:function (form ,e){
                e.preventDefault();
                var formData = new FormData(form);
                $.ajax({
                    url:"../../../Controller/categoryController/addCategoryController.php",
                    method:"POST",
                    dataType: 'json',
                    data: formData,
                    contentType: false,
                    processData: false,

                    success: function(response){
                        if (response.success){
                            $("#message2").removeClass('text-danger').addClass('text-success').text(response.message).show();
                            $("#message").hide()
                            $("#message1").hide()
                            tabledata();
                        }
                    },

                    error: function(xhr){
                        var errorresponse = JSON.parse(xhr.responseText);
                        console.log(errorresponse.message);
                        $("#message").removeClass('text-success').addClass('text-danger').text(errorresponse.message).show();
                        $("#message2").hide()
                        $("#message1").hide()
                    }
                });
            }
        });


       //  display data

       function tabledata(){
           $.ajax({
               url:"../../../Controller/categoryController/addCategoryController.php",
               method : "GET",
               dataType : 'json',
               success : function (response){
                   if (response.success) {
                       var tableHtml = "";
                       response.data.forEach(function (item) {
                           tableHtml += "<tr>";
                           tableHtml += "<td>" + item.id + "</td>";
                           tableHtml += "<td>" + item.name + "</td>";
                           tableHtml += "<td><button class='btn btn-primary update-btn' data-bs-toggle='modal' data-bs-target='#exampleModal' data-id='" + item.id + "'>Update</button>";
                           tableHtml += "<button class='btn btn-danger delete-btn' data-id='" + item.id + "'>Delete</button></td>";
                           tableHtml += "</tr>";
                       });
                       $("#table-data").html(tableHtml);
                   }
               },
               error: function (response){
                   $("#table-data").html("<tr><td colspan='4'>" + response.message + "</td></tr>");
               }
           });
       }
       tabledata();


        // delete category

        $(document).on('click', '.delete-btn', function (e) {
            e.preventDefault();
            var deleteid = $(this).data('id');

            $.ajax({
                url: "../../../Controller/categoryController/addCategoryController.php",
                method:"POST",
                dataType : 'json',
                data: { deleteid: deleteid },
                success: function (response) {
                    if (response.success) {
                        $("#message2").removeClass('text-danger').addClass('text-success').text(response.message);
                        tabledata();
                    }
                },
                error: function(xhr){
                    var errorresponse = JSON.parse(xhr.responseText)
                    alert(errorresponse.message);
                }
            });
        });

        // open modal

        $(document).on('click', '.update-btn', function () {
            var updateid = $(this).data('id');
            $.ajax({
                url: "../../../Controller/categoryController/addCategoryController.php",
                method:"POST",
                dataType : 'json',
                data: { updateid: updateid },
                success: function (response) {
                   if(response.success){
                       var item = response.data[0]
                       $("#ec_name").val(item.name);
                       $("#eid").val(item.id);
                   }
                },
                error: function(xhr){
                    var errorresponse = JSON.parse(xhr.responseText)
                    alert(errorresponse.message);
                }
            });
        });

        // update data

        $(document).on('click', '.update', function (e) {
            e.preventDefault();
            var eid = $('#eid').val();
            var name = $('#ec_name').val();

            $.ajax({
                url: "../../../Controller/categoryController/addCategoryController.php",
                type: "POST",
                data: { eid: eid ,ec_name : name},
                success: function (response) {
                    if(response.success){
                        $("#message2").removeClass('text-danger').addClass('text-success').text(response.message).show();
                        $("#message1").hide();
                        $("#message").hide();
                        $('#exampleModal').modal('hide'); // Close the modal
                        tabledata();
                    }
                },
                error: function(xhr){
                    var errorresponse = JSON.parse(xhr.responseText);
                    console.log(errorresponse);
                    if(errorresponse.data === 1){
                        alert(errorresponse.message)
                    }else {
                        $("#message1").removeClass('text-success').addClass('text-danger').text(errorresponse.message).show();
                        $("#message2").hide();
                        $("#message").hide();
                    }
                }
            });
        });


        $('#exampleModal').on('hidden.bs.modal', function () {
            $("#message1").hide();
        });
    });
</script>
</body>
</html>
