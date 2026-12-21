<?php
include("connection.php");
if(isset($_REQUEST['btn_submit']))
{
  $email=$_REQUEST['email'];
  $password=$_REQUEST['password'];
  $select="select * from adminlogin where emailid='$email' and password='$password'";
  $res=mysqli_query($conn,$select);
  $row=mysqli_fetch_array($res);
  //customer login
  $query="select * from customer_reg where emailid='$email' and password='$password'";
  $result=mysqli_query($conn,$query);
  $cusrow=mysqli_fetch_array($result);

  if(mysqli_num_rows($res)>0)
  {
    $_SESSION['admin']=$email;
    echo"<script>window.location='adminpanel/pages/forms/product.php'</script>";
  }
elseif(mysqli_num_rows($result)>0)
{
  $_SESSION['customer']=$email;
  echo"<script>window.location='customerhome.php'</script>";
}
 else
  {
     echo'<script>alert("invalid email id & password")</script>';
     echo"<script>window.location='login.php'</script>";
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
        include("menu.php");
      ?>

    </header>
    <!-- end header section -->

  </div>
  <!-- end hero area -->

  <!-- contact section -->

  <section class="contact_section layout_padding">
    <div class="container px-0">
      <div class="heading_container ">
        <h2 class="">
          signin
        </h2>
      </div>
    </div>
    <div class="container container-bg">
      <div class="row">
        <div class="col-lg-7 col-md-6 px-0">
          <div class="map_container">
            <div class="map-responsive">
            <img src="images\jewellery5.jpg"/>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-5 px-0">
          <form method="post">
            <div>
              <input type="email" name="email" class="glyphicon glyphicon-email" placeholder="Enter email id" />
            </div>
            <div>
              <input type="password" name="password" placeholder="Enter the password" />
            </div>
            <div>
              <input type="submit" style="color:blue; background-color:skyblue" name="btn_submit"/>
            </div>
          </form>
          <center>
            <a href="registrastion form.php" style="color:blye">***registrastion form***</a>
          </center>
        </div>
      </div>
    </div>
  </section>

  <!-- end contact section -->

  <!-- info section -->

  <?php
include("footer.php");
 ?>
</body>

</html>