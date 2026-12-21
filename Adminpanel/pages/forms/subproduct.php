<?php
 include("connection.php");
 include("adminsession.php");
 if(isset($_REQUEST['btn_submit']))
 {
    $product=$_REQUEST['productname'];
    $subproduct=$_REQUEST['subproductname'];
    $insert="insert into subproduct values(null,'$product','$subproduct')";
    mysqli_query($conn,$insert);
 }
 if(isset($_REQUEST['del']))
 {
  $del=$_REQUEST['del'];
  $delete="delete from subproduct where spid='$del'";
  mysqli_query($conn,$delete);
  header("location:subproduct.php");
 }
 if(isset($_REQUEST['edit']))
 {
  $edit=$_REQUEST['edit'];
  $select="select * from subproduct where spid='$edit'";
  $res=mysqli_query($conn,$select);
  $row=mysqli_fetch_array($res);
 }
 if(isset($_REQUEST['btn_update']))
 {
    $n=$_REQUEST['subproductname'];
    $update="update subproduct set subproductname='$n' where spid='$edit'";
    mysqli_query($conn,$update);
    header("location:subproduct.php");
 }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php
    include("adminheadcss.php");
  ?>
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
  <!-- Navbar -->
   <?php
       include("adminmenu.php");
   ?>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>sub product master</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">sub product master</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->
          <div class="col-md-12">
            <!-- jquery validation -->
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title"> sub product master</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form method="post">
               <?php
                  if(isset($_REQUEST['edit']))
                  {
               ?>
               <div class="card-body">
                  <div class="form-group">
                    <label for="exampleInputEmail1">update sub product name</label>
                    <input type="text" value="<?php echo $row['subproductname'];?>" name="subproductname" class="form-control" id="exampleInputEmail1" 
                    placeholder="Enter subproduct name" pattern="[A-Z a-z]{3,}" title="minimum 3 character required" onKeyPress="return (event.charCode >64 && event.charCode < 90)
                    || (event.charCode >96 && event.charCode < 123) || (event.charCode==32)"  required>
                  </div>
                 
                  
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                  <input type="submit" class="btn btn-primary" name="btn_update" value="update">
                </div>
                  <?php
                  }
                  else
                  {
                  ?>
                   <div class="card-body">
                  <div class="form-group">
                    <label for="exampleInputEmail1">product name</label>
                    <select name="productname" class="form-control" required>
                      <option value="" selected="selected">--select Product name--</option>
                      <?php
                      $select= "SELECT * FROM product";
                      $res= mysqli_query($conn,$select);
                      while($row = mysqli_fetch_assoc($res))
                      {
                        ?>
                    <option value="<?php echo $row['pid']; ?>"><?php echo $row['productname']; ?></option>
                        <?php
                        }
                        ?>
                    </select>
                  </div>
                  <div class="form-group">
                    <label for="exampleInputEmail1">Sub product name</label>
                    <input type="text" name="subproductname" class="form-control" id="exampleInputEmail1" 
                    placeholder="Enter sub product name" pattern="[A-Z a-z]{3,}" title="minimum 3 character required" onKeyPress="return (event.charCode>64 && event.charCode<90)
                    || (event.charCode>96 && event.charCode < 123) || (event.charCode==32)"  required>
                  </div>
                 
                  
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                  <input type="submit" class="btn btn-primary" name="btn_submit">
                </div>
                <?php
                  }
                  ?>
              </form>
            </div>
            <!-- /.card -->
            </div>
          <!--/.col (left) -->
          <!-- right column -->
          <div class="col-md-12">
          <div class="card">
              <div class="card-header">
                <h3 class="card-title">View Detail</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>pid</th>
                    <th>productname</th>
                    <th>sub product name</th>
                    <th>delete</th>
                  </tr>
                  </thead>
                  <tbody>
                        <?php
                        $select="select * from subproduct join product on product.pid=subproduct.sproductid";
                        $res=mysqli_query($conn,$select);
                        while($row=mysqli_fetch_array($res))
                        {
                        ?>
                        <tr>
                          <td><?php echo $row['spid'];?></td>
                          <td><?php echo $row['productname'];?></td>
                          <td><?php echo $row['subproductname'];?></td>
                          <td>
                            <a href="subproduct.php?del=<?php echo $row['spid'];?>"
                            onclick="return confirm('are u sure delete?')" class="btn btn-danger">delete</a>
                            <a href="subproduct.php?edit=<?php echo $row['spid'];?>"class="btn btn-success">update</a>
                          </td>
                        </tr>
                        <?php
                        }
                        ?>
                  </tbody>
                  <tfoot>
                  <tr>
                    <th>pid</th>
                    <th> product name</th>
                    <th>sub product name</th>
                    <th>delete</th>
                  </tr>
                  </tfoot>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
          </div>
          <!--/.col (right) -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
 <?php
   include("adminfooter.php");
 ?>
  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="../../plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="../../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- jquery-validation -->
<script src="../../plugins/jquery-validation/jquery.validate.min.js"></script>
<script src="../../plugins/jquery-validation/additional-methods.min.js"></script>
<!-- AdminLTE App -->
<script src="../../dist/js/adminlte.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="../../dist/js/demo.js"></script>
<!-- Page specific script -->
<script>
$(function () {
  $.validator.setDefaults({
    submitHandler: function () {
      alert( "Form successful submitted!" );
    }
  });
  $('#quickForm').validate({
    rules: {
      email: {
        required: true,
        email: true,
      },
      password: {
        required: true,
        minlength: 5
      },
      terms: {
        required: true
      },
    },
    messages: {
      email: {
        required: "Please enter a email address",
        email: "Please enter a valid email address"
      },
      password: {
        required: "Please provide a password",
        minlength: "Your password must be at least 5 characters long"
      },
      terms: "Please accept our terms"
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.closest('.form-group').append(error);
    },
    highlight: function (element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
    }
  });
});
</script>
<!-- DataTables  & Plugins -->
<script src="../../plugins/datatables/jquery.dataTables.min.js"></script>
<script src="../../plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="../../plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="../../plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="../../plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="../../plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="../../plugins/jszip/jszip.min.js"></script>
<script src="../../plugins/pdfmake/pdfmake.min.js"></script>
<script src="../../plugins/pdfmake/vfs_fonts.js"></script>
<script src="../../plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="../../plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="../../plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<!-- AdminLTE App -->
<script src="../../dist/js/adminlte.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="../../dist/js/demo.js"></script>
<!-- Page specific script -->
<script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });
</script>

</body>
</html>