<?php
include("connection.php");
include("customersession.php");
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
                <h2 align="center">
                   view profile
            
                </h2>
              </div>
            <table border="1" cellspacing="0" cellpadding="0" align="center">
              <tr>
                <th colspan=2 width="301" valign="top"><p align="center"><strong>profile</strong></p></th>
              </tr>
              <tr>
                <td width="301" valign="top"><p align="center"><strong>fullname</strong></p></td>
                <td width="301" valign="top"><p align="center"><?php echo $fullname;?></p></td>
              </tr>
              <tr>
                <td width="301" valign="top"><p align="center"><strong>address</strong></p></td>
                <td width="301" valign="top"><p align="center"><?php echo $address;?></p></td>
              </tr>
              <tr>
                <td width="301" valign="top"><p align="center"><strong>city</strong></p></td>
                <td width="301" valign="top"><p align="center"><?php echo $city;?></p></td>
              </tr>
              <tr>
                <td width="301" valign="top"><p align="center"><strong>gender</strong></p></td>
                <td width="301" valign="top"><p align="center"><?php echo $gender;?></p></td>
              </tr>
              <tr>
                <td width="301" valign="top"><p align="center"><strong>mobileno</strong></p></td>
                <td width="301" valign="top"><p align="center"><?php echo $mobileno;?></p></td>
              </tr>
              <tr>
                <td width="301" valign="top"><p align="center"><strong>dob</strong></p></td>
                <td width="301" valign="top"><p align="center"><?php echo $dob;?></p></td>
              </tr>
              <tr>
                <td width="301" valign="top"><p align="center"><strong>emailid</strong></p></td>
                <td width="301" valign="top"><p align="center"><?php echo $emailid;?></p></td>
              </tr>
              <tr>
                <td width="301" valign="top"><p align="center"><strong>status</strong></p></td>
                <td width="301" valign="top"><p align="center"><?php echo $status;?></p></td>
              </tr>
              <tr>
                <td width="301" valign="top"><p align="center"><strong>dateofreg</strong></p></td>
                <td width="301" valign="top"><p align="center"><?php echo $dateofreg;?></p></td>
              </tr>
            </table>
            <div class="d-flex"></div>
            <a href="changepassword.php" >
            <input type="button" value="change password"  style="color:blue; background-color:lightgreen"/></a>
            </div>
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