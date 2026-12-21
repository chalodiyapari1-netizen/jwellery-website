<?php
 include("connection.php");
 include("adminsession.php");
 if(isset($_REQUEST['btn_submit']))
 {
    $code=10001;
    $sel="select * from product_entry";
    $res=mysqli_query($conn,$sel);
    while($row=mysqli_fetch_array($res))
    {
      $code=$row['pe_code']+1;
    }
      $txt_product=$_REQUEST['productname'];
      $txt_bnm=$_REQUEST['txt_bnm'];
      $pname=$_REQUEST['pname'];
      $date=$_REQUEST['date'];
      $cgst=$_REQUEST['txt_cgst'];
      $sgst=$_REQUEST['txt_sgst'];
      $desc=$_REQUEST['txt_desc'];
      foreach($_FILES['userfile']['error'] as $key=>$error)
      {
        if($error == UPLOAD_ERR_OK)
        {
          $name=$_FILES['userfile']['name'][$key];
          $tmp=$_FILES['userfile']['tmp_name'][$key];
          $type=$_FILES['userfile']['type'][$key];
          $size=$_FILES['userfile']['size'][$key];
          $temp=explode(".",$name);
          $dt=date('dmY_');
          $file="IMG_".$dt.rand().".".end($temp);
          $path="product/".$file;
          move_uploaded_file($tmp,$path);
          $ins="insert into product_entry values(null,'$txt_product','$txt_bnm','$pname','$code','$date','$cgst','$sgst','$file','$desc')";
          $res=mysqli_query($conn,$ins);
        }
      }
      $no=$_REQUEST['txt_no_size'];
      for($i=1;$i<=$no;$i++)
      {
        $size1=$_REQUEST['txt_size'.$i];
        $qty=$_REQUEST['txt_qty'.$i];
        $pprice=$_REQUEST['txt_pprice'.$i];
        $saleprice=$_REQUEST['txt_saleprice'.$i];
        $insert="insert into product_size_price values(null,'$code','$size1','$qty','$pprice','$saleprice')";
        $res=mysqli_query($conn,$insert);
        echo '<script>alert("product entry inserted successfully")</script>';
        echo "<script>window.location='purchasedetail.php'</script>";
      }
 }
//  if(isset($_REQUEST['del']))
//  {
//   $del=$_REQUEST['del'];
//   $delete="delete from subproduct where spid='$del'";
//   mysqli_query($conn,$delete);
//   header("location:subproduct.php");
//  }
//  if(isset($_REQUEST['edit']))
//  {
//   $edit=$_REQUEST['edit'];
//   $select="select * from subproduct where spid='$edit'";
//   $res=mysqli_query($conn,$select);
//   $row=mysqli_fetch_array($res);
//  }
//  if(isset($_REQUEST['btn_update']))
//  {
//     $n=$_REQUEST['subproductname'];
//     $update="update subproduct set subproductname='$n' where spid='$edit'";
//     mysqli_query($conn,$update);
//     header("location:subproduct.php");
//  }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php
    include("adminheadcss.php");
  ?>
  <script>
function validate(field, query) 
{
	var xmlhttp;
	if (window.XMLHttpRequest) 
	{ 
		// for IE7+, Firefox, Chrome, Opera, Safari
		xmlhttp = new XMLHttpRequest();
	} 
	else 
	{ 
		// for IE6, IE5
		xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
	}
	
	xmlhttp.onreadystatechange = function() 
	{
		if (xmlhttp.readyState != 4 && xmlhttp.status == 200) 
		{
			document.getElementById(field).innerHTML = "Validating..";
		} 
		else if (xmlhttp.readyState == 4 && xmlhttp.status == 200) 
		{
			document.getElementById(field).innerHTML = xmlhttp.responseText;
		} 
		/*else 
		{
			document.getElementById(field).innerHTML = "Error Occurred. <a href='index.php'>Reload Or Try Again</a> the page.";
		}*/
	}
	xmlhttp.open("GET", "ajax.php?field=" + field + "&query=" + query, false);
	xmlhttp.send();
}
function size123(field, query) 
{
	var xmlhttp;
	if (window.XMLHttpRequest) 
	{ 
		// for IE7+, Firefox, Chrome, Opera, Safari
		xmlhttp = new XMLHttpRequest();
	} 
	else 
	{ 
		// for IE6, IE5
		xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
	}
	
	xmlhttp.onreadystatechange = function() 
	{
		if (xmlhttp.readyState != 4 && xmlhttp.status == 200) 
		{
			document.getElementById(field).innerHTML = "Validating..";
		} 
		else if (xmlhttp.readyState == 4 && xmlhttp.status == 200) 
		{
			document.getElementById(field).innerHTML = xmlhttp.responseText;
		} 
		/*else 
		{
			document.getElementById(field).innerHTML = "Error Occurred. <a href='index.php'>Reload Or Try Again</a> the page.";
		}*/
	}
	xmlhttp.open("GET", "color_ajax.php?field=" + field + "&query=" + query, false);
	xmlhttp.send();
}
</script>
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
            <h1>purchase entry master</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">purchase entry master</li>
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
                <h3 class="card-title"> purchase entry master</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form method="post" enctype="multipart/form-data">
               
                   <div class="card-body">
                  <div class="form-group">
                    <label for="exampleInputEmail1">product name</label>
                    <select name="productname" class="form-control" onChange="validate('productid',this.value)" required>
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
                    <div id="productid"></div>
                  </div>
                  <div class="form-group">
                    <label for="exampleInputEmail">product</label>
                    <input type="text" class="form-control" name="pname" placeholder="Enter product" required>
                  </div>
                  <div class="form-group">
                    <label for="exampleInputEmail">date</label>
                    <input type="date" class="form-control" name="date" min="<?php echo date('Y-m-d');?>" required>
                  </div>
                  <div class="form-group">
                    <label for="exampleInputEmail">CGST</label>
                    <input type="text" class="form-control" name="txt_cgst" placeholder="Enter CGST" pattern="[0-9]{1,2}" title="only enter digit" required>
                  </div>
                  <div class="form-group">
                    <label for="exampleInputEmail">SGST</label>
                    <input type="text" class="form-control" name="txt_sgst" placeholder="Enter SGST" pattern="[0-9]{1,2}" title="only enter digit" required>
                  </div>
                  <div class="form-group">
                    <label for="exampleInputEmail">Image</label>
                    <input type="file" class="form-control" name="userfile[]"  required>
                  </div>
                  <div class="form-group">
                    <label for="exampleInputEmail">no of size</label>
                    <input type="text" class="form-control" name="txt_no_size" placeholder="Enter no of size" pattern="[0-9]{1,2}" title="only enter digit" onkeyup="size123('size',this.value)" required>
                  </div>
                  <div class="form-group">
                    <div id="size"></div>
                  </div>
                  <div class="form-group">
                    <label for="exampleInputEmail">Description</label>
                    <textarea  class="form-control" name="txt_desc"  required></textarea>
                  </div>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                  <input type="submit" class="btn btn-primary" name="btn_submit">
                </div>
                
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
<script src="../../plugins/jquery/jquery.min.js"></>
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