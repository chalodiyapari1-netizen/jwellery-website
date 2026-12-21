<?php
 include("connection.php");
 include("adminsession.php");
//  if(isset($_REQUEST['btn_submit']))
//  {
//     $n=$_REQUEST['fullname'];
//     $insert="insert into customer_reg values(null,'$n')";
//     mysqli_query($conn,$insert);
//  }
 if(isset($_REQUEST['del']))
 {
  $del=$_REQUEST['del'];
  $delete="delete from customer_reg where cid='$del'";
  mysqli_query($conn,$delete);
  header("location:customerdetail.php");
 }
//  if(isset($_REQUEST['edit']))
//  {
//   $edit=$_REQUEST['edit'];
//   $select="select *from customer_reg where cid='$edit'";
//   $res=mysqli_query($conn,$select);
//   $row=mysqli_fetch_array($res);
//  }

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
    
    <!-- Main content -->
    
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
                    <th>cid</th>
                    <th>fullname</th>
                    <th>address</th>
                    <th>city</th>
                    <th>gender</th>
                    <th>mobileno</th>
                    <th>dob</th>
                    <th>emailid</th>
                    <th>status</th>
                    <th>dateofreg</th>
                    <th>delete</th>
                  </tr>
                  </thead>
                  <tbody>
                        <?php
                        $select="select * from customer_reg";
                        $res=mysqli_query($conn,$select);
                        while($row=mysqli_fetch_array($res))
                        {
                        ?>
                        <tr>
                          <td><?php echo $row['cid'];?></td>
                          <td><?php echo $row['fullname'];?></td>
                          <td><?php echo $row['address'];?></td>
                          <td><?php echo $row['city'];?></td>
                          <td><?php echo $row['gender'];?></td>
                          <td><?php echo $row['mobileno'];?></td>
                          <td><?php echo $row['dob'];?></td>
                          <td><?php echo $row['emailid'];?></td>
                          <td><?php echo $row['status'];?></td>
                          <td><?php echo $row['dateofreg'];?></td>
                          
                          <td>
                          <a href="customerdetail.php?del=<?php echo $row['cid'];?>"
                          onclick="return confirm('are u sure delete?')" class="btn btn-danger">delete</a>
                            
                          </td>
                        </tr>
                        <?php
                        }
                        ?>
                  </tbody>
                  <tfoot>
                  <tr>
                  <th>cid</th>
                    <th>fullname</th>
                    <th>address</th>
                    <th>city</th>
                    <th>gender</th>
                    <th>mobileno</th>
                    <th>dob</th>
                    <th>emailid</th>
                    <th>status</th>
                    <th>dateofreg</th>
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
