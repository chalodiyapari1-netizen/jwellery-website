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
          <div class="col-md-12">
            <div class="img_container">
              
            
          
          <!-- <div class="col-md-7">
            <div class="detail-box">
              <div class="heading_container"> -->
                <h2>order</h2>
              <table class="table table-bordered">
                <tr style="color:white;">
                  <th>id</th>
                  <th>product code</th>
                  <th>customer name</th>
                  <th>address</th>
                  <th>contact no</th>
                  <th>alternative contact no</th>
                  <th>pincode</th>
                  <th>order date</th>  
                  <th>payment type</th>             
                </tr>
                <?php
                $select="select * from c_purchase join pincode on pincodeid=c_purchase.cp_pincode";
                $res=mysqli_query($conn,$select);
                while($row=mysqli_fetch_array($res))
                {
                  ?>
                  <tr style="color:white;">
                    <td><?php echo $row['cp_id'];?></td>
                    <td><?php echo $row['cp_code'];?><a href="cust_viewproduct.php?product=<?php echo $row['cp_code'];?>" class="btn btn-primary">view product</td>
                    <td><?php echo $row['cp_name'];?></td>
                    <td><?php echo $row['cp_address'];?></td>
                    <td><?php echo $row['cp_contact'];?></td>
                    <td><?php echo $row['cp_alternative_contact'];?></td>
                    <td><?php echo $row['pincodeno'];?></td>
                    <td><?php echo $row['cp_date'];?></td>
                    <td><?php echo $row['cp_paymenttype'];?></td>
                    
                  </tr>
                  <?php
                }
                ?>
              </table>
                
              </div>
            
            
              
              </div>
              <div class="col-md-7">
            <div class="detail-box">
              <div class="heading_container">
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