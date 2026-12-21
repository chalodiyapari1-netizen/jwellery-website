<?php
 include("connection.php");
 if(isset($_REQUEST['btn_submit']))
 {
    $fullname=$_REQUEST['fullname'];
    $address=$_REQUEST['address'];
    $city=$_REQUEST['city'];
    $gender=$_REQUEST['gender'];
    $mobileno=$_REQUEST['mobileno'];
    $dob=$_REQUEST['dob'];
    $emailid=$_REQUEST['emailid'];
    $password=$_REQUEST['password'];
    $date=date('Y-m-d');
    $insert="insert into customer_reg values(null,'$fullname','$address','$city','$gender','$mobileno','$dob','$emailid','$password','active','$date')";
    mysqli_query($conn,$insert);
 }
 ?>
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
  
  <div class="heading_container ">
  <center><br/><h1>Registrastion form</h1></center>
    <div class="container mt-3">
    <div class="container px-0">
    <div class="container container-bg">
    
        <form method="post">
            <div class="md-3 mt-3">
              
                <label class="form-lable">fullname:</label>
                <input type="text" placeholder="enter fullname" class="form-control" name="fullname" required/>
                <br/>
                <label class="form-lable">address:</label>
                <input type="text" placeholder="enter address" class="form-control" name="address" required/>
                <br/>
                <label class="form-lable">city:</label>
                <input type="text" placeholder="enter city" class="form-control" name="city" required/>
                <br/>
                <label class="form-lable">gender:</label><br/>
                <input type="radio" name="gender" value="male" required/>male&nbsp;
                <input type="radio" name="gender" value="female" required/>female&nbsp;
                <input type="radio" name="gender" value="other" required/>other
                <br/>
                <br/>
                <label class="form-lable">mobileno:</label>
                <input type="number" placeholder="enter mobile no" class="form-control" name="mobileno" required/>
                <br/>
                <label class="form-lable">dob:</label>
                <input type="date" class="form-control" name="dob" max="<?php echo date('Y-m-d');?>" required/>
                <br/>
                <label class="form-lable">emailid:</label>
                <input type="text" placeholder="enter email" class="form-control" name="emailid" required/>
                <br/>
                <label class="form-lable">password:</label>
                <input type="password" placeholder="enter the password" class="form-control" name="password" required/>
                <br/>
                <!-- <label class="form-lable">status:</label>
                <input type="text" placeholder="enter status" class="form-control" name="status" required/>
                <br/>
                <label class="form-lable">dateofreg:</label>
                <input type="text"  class="form-control" name="dateofreg" required/>
                <br/> -->
                <div>
              <input type="submit" class="form-control"  style="color:blue; background-color:skyblue" name="btn_submit" value="register"/>
            </div>
            </div>
            <br/>
           <center> <a href="login.php" style="color:blye">***login***</a></center>
        </form><hr/>
        
    </div>
</div>
</div>

</div>

  <!-- end hero area -->

  <!-- contact section -->

  <!-- <section class="contact_section layout_padding">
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
         <center> <form action="#">
          <div>
              <input type="text" placeholder="enter your fullname" />
            </div>
            <div>
              <input type="email" placeholder="Enter email id" />
            </div>
            <div>
              <input type="radio" name="A"/>male<input type="radio" name="b"/>female  
            </div>
            <div>
              <input type="submit" style="color:blue; background-color:skyblue" name="btn_submit"/>
            </div>
          </form>
</center>
        </div>
      </div>
    </div>
  </section> -->

  <!-- end contact section -->

  <!-- info section -->

  <?php
include("footer.php");
 ?>
</body>

</html>