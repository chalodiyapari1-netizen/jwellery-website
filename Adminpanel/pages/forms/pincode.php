<?php
 include("connection.php");
 include("adminsession.php");
 if(isset($_REQUEST['btn_submit']))
 {
    $n=$_REQUEST['pincodeno'];
    $insert="insert into pincode values(null,'$n')";
    mysqli_query($conn,$insert);
 }
 if(isset($_REQUEST['del']))
 {
  $del=$_REQUEST['del'];
  $delete="delete from pincode where pincodeid='$del'";
  mysqli_query($conn,$delete);
  header("location:pincode.php");
 }
 if(isset($_REQUEST['edit']))
 {
  $edit=$_REQUEST['edit'];
  $select="select * from pincode where pincodeid='$edit'";
  $res=mysqli_query($conn,$select);
  $row=mysqli_fetch_array($res);
 }
 if(isset($_REQUEST['btn_update']))
 {
    $n=$_REQUEST['pincodeno'];
    $update="update pincode set pincodeno='$n' where pincodeid='$edit'";
    mysqli_query($conn,$update);
    header("location:pincode.php");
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
            <h1>pincode master</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">pincode master</li>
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
                <h3 class="card-title">pincode master</h3>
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
                    <label for="exampleInputEmail1">update pincode</label>
                    <input type="text" value="<?php echo $row['pincodeno'];?>" name="pincodeno" class="form-control" id="exampleInputEmail1" 
                    placeholder="Enter pincode no" pattern="[0-9]{6,6}" title="minimum & meximum 6 digited required"  required>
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
                    <label for="exampleInputEmail1">pincode</label>
                    <input type="text" name="pincodeno" class="form-control" id="exampleInputEmail1" 
                    placeholder="Enter pincode no" pattern="[0-9]{6,6}" title="minimum & meximum 6 digited required"  required>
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
                    <th>pincode id</th>
                    <th>pincode no</th>
                    <th>delete</th>
                  </tr>
                  </thead>
                  <tbody>
                        <?php
                        $select="select * from pincode";
                        $res=mysqli_query($conn,$select);
                        while($row=mysqli_fetch_array($res))
                        {
                        ?>
                        <tr>
                          <td><?php echo $row['pincodeid'];?></td>
                          <td><?php echo $row['pincodeno'];?></td>
                          <td>
                            <a href="pincode.php?del=<?php echo $row['pincodeid'];?>"
                            onclick="return confirm('are u sure delete?')" class="btn btn-danger">delete</a>
                            <a href="pincode.php?edit=<?php echo $row['pincodeid'];?>"class="btn btn-success">update</a>
                          </td>
                        </tr>
                        <?php
                        }
                        ?>
                  </tbody>
                  <tfoot>
                  <tr>
                    <th>pincode id</th>
                    <th>pincode no</th>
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
