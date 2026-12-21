<?php
 include("connection.php");
 include("adminsession.php");

 if(isset($_REQUEST['cof']))
 {
  $cof=$_REQUEST['cof'];
  $update="update c_cart set cc_status='processed' where cc_id='$cof'";
  mysqli_query($conn,$update);
  header("location:order.php");
 }
 if(isset($_REQUEST['dis']))
 {
  $dis=$_REQUEST['dis'];
  $update="update c_cart set cc_status='dispatched' where cc_id='$dis'";
  mysqli_query($conn,$update);
  header("location:order.php");
 }
 if(isset($_REQUEST['dispatch']))
 {
  $dispatch=$_REQUEST['dispatch'];
  $update="update c_cart set cc_status='delivered' where cc_id='$dispatch'";
  mysqli_query($conn,$update);
  header("location:order.php");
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
                 
                  <th>Id</th>
				 <th>Image</th>
	 <th>Product Name</th>
	 <th>Sub Product Name</th>
	 <th> Name</th>
	 <th>Quantity</th>
	 <th>Price</th>
   <th>total</th>
	  <th>Status</th>
    <th>tracking</th>
                  </tr>
                  </thead>
                  <tbody>
                        <?php
                        $product=$_REQUEST['product'];
                        $select="select * from c_cart join product_size_price on product_size_price.psp_id=c_cart.psp_id join product_entry on product_entry.pe_code=product_size_price.pe_code join subproduct on subproduct.spid=product_entry.p_subid join product on product.pid=subproduct.sproductid where c_cart.cp_code='$product' ";
                        $res=mysqli_query($conn,$select);
                        while($row=mysqli_fetch_array($res))
                        {
                        $qty=$row['cc_qty'];
                          $price=$row['cc_price'];
                          $tot=$price * $qty;
                        ?>
                        <tr style="color:black">
                          <td><?php echo $row['cc_id'];?></td>
		<td><img src="product/<?php echo $row['product_image']; ?>" height="50px" width="50px"></td>
			  <td><?php echo $row['productname'];?></td>
			  <td><?php echo $row['subproductname'];?></td>
			  <td><?php echo $row['pname'];?> - <?php echo $row['pcolor'];?></td>
			  <td><?php echo $row['cc_qty'];?></td>
			  <td><?php echo $row['cc_price'];?> Rs</td>
			  <td id="<?php echo $row['cc_id']; ?>"><?php echo number_format($tot,2)?> Rs</td>
			  <td>
			  <?php
			  if($row['cc_status']=='ordered')
			  {
			  ?>
	<a href="customer_viewproduct.php?cof=<?php echo $row['cc_id'];?>" onClick="return confirm('Are u sure Your Product Will Be Confrim to proccessed?')" class="btn btn-success"><?php echo $row['cc_status'];?></a>
	   <?php
	   }
	   else if($row['cc_status']=='processed')
	   {
	   ?>
     <a href="customer_viewproduct.php?dis=<?php echo $row['cc_id'];?>" onClick="return confirm('Are u sure Your Product Will proccessed to dispatch?')" class="btn btn-info"><?php echo $row['cc_status'];?></a>
     <?php
     }
     else if($row['cc_status']=='dispatched')
     {
      ?>
      <a href="customer_viewproduct.php?dispatch=<?php echo $row['cc_id'];?>" onClick="return confirm('Are u sure Your Product Will dispatch to delivered?')" class="btn btn-primary"><?php echo $row['cc_status'];?></a>
      <?php
     }
     else if($row['cc_status']=='delivered')
     {
      ?>
      <b  class="btn btn-secondary"><?php echo $row['cc_status'];?></b>
	   <?php
	   }
     else
     {
	   ?>
     <b  class="btn btn-danger"><?php echo $row['cc_status'];?></b>
     <?php
     }
     ?>
			  </td>
        <td><a href="tracking.php?t=<?php echo $row['cc_id'];?>" class="btn btn-warning">tracking</td>
			  </tr>
		<?php
		}
		?>
    </tr>
                  </tbody>
                  <tfoot>
                  <tr>
                             
                  <th>Id</th>
				 <th>Image</th>
	 <th>Product Name</th>
	 <th>Sub Product Name</th>
	 <th> Name</th>
	 <th>Quantity</th>
	 <th>Price</th>
   <th>total</th>
	  <th>Status</th>
    <th>tracking</th>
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
