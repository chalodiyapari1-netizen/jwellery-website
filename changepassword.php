<?php
include("connection.php");
include("customersession.php");
$msg="";
if(isset($_REQUEST['btn_submit']))
{
  $oldpassword=$_REQUEST['oldpassword'];
  $newpassword=$_REQUEST['password'];
  $cpassword=$_REQUEST['cpassword'];
  $changeselect="select * from customer_reg where password='$oldpassword' and emailid='$email'";
  $cresult=mysqli_query($conn,$changeselect);
  if(mysqli_num_rows($cresult)>0)
  {
    if($_REQUEST['password'] == $_REQUEST['cpassword'])
    {
      $ql="update customer_reg set password='$newpassword' where emailid='$email'";
      mysqli_query($conn,$ql);
      $msg="successfully change password";
    }
    else
    {
      $msg="new and confrim password are not match";
    }
  }
  else
  {
     $msg="old password is invalid";
  }
}
?>

<!DOCTYPE html>
<html>

<head>
  <?php
     include("headcss.php");
  ?>
  </head>

<body>
  <div class="hero_area">
    <!-- header section strats -->
    <header class="header_section">
     <?php
      include("customermenu.php");
     ?>
    </header>
    <!-- end header section -->
    <!-- slider section -->

   
    <!-- end slider section -->
  </div>
  <!-- end hero area -->

  <!-- shop section -->

  
  <!-- end shop section -->

  <!-- saving section -->

 
  <!-- end saving section -->

  <!-- why section -->

  
  <!-- end why section -->


  <!-- gift section -->
<br/>
  <section class="gift_section layout_padding-bottom">
    <div class="box ">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-5">
            <div class="img_container">
              <div class="img-box">
                <img src="images\jewellery1.jpg" alt="" width="500" height="450" >
              </div>
            </div>
          </div>
          <div class="col-md-7">
            <div class="detail-box">
              <div class="heading_container">
                <form method="post">
                  <h2>change password</h2>
                  <?php
                  if($msg != '')
                  {
                    echo "****".$msg;
                  }
                  ?>
                  <div class="form-group">
                    <label>old password</label>
                    <input type="password" name="oldpassword" class="form-control" placeholder="enter old password" require>
                  </div>
                  <div class="form-group">
                    <label>new password</label>
                    <input type="password" name="password" class="form-control" placeholder="enter new password" require>
                  </div>
                  <div class="form-group">
                    <label>confrim password</label>
                    <input type="password" name="cpassword" class="form-control" placeholder="enter confrim password" require>
                  </div>
                  <div class="from-group" align="center">
                    <input type="submit" name="btn_submit" value="submit" class="btn btn-info">
                  </div>
                </form>
              <div class="btn-box">
                <!-- <a href="#" class="btn1">
                  Buy Now
                </a>
                <a href="#" class="btn2">
                  See More -->
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>


  <!-- end gift section -->


  <!-- contact section -->

  
  <!-- end contact section -->

  <!-- client section -->
  <!-- end client section -->

  <!-- info section -->

  <?php
  include("footer.php")
  ?>

</body>

</html>