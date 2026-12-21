<?php 
include("connection.php");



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

  <!-- shop section -->

  <section class="shop_section layout_padding">
    <div class="container">
     
      <div class="row">
        <?php
        $select="select * from product_entry join product_size_price on product_size_price.pe_code=product_entry.pe_code";
        $res=mysqli_query($conn,$select);
        while($row=mysqli_fetch_array($res))
        {
        ?>
        <div class="col-sm-6 col-md-4 col-lg-3">
          <div class="box">
            <a href="">
              <div class="img-box">
                <img src="Adminpanel/pages/forms/product/<?php echo $row['product_image']; ?>" alt="">
              </div>
              <div class="detail-box">
                <h6>
                  <?php echo $row['pname']; ?>-<?php echo $row['pcolor']; ?>
                </h6>
                <h6>
                  Price
                  <span> Rs.
                    <?php
                    $total=0;
                    $tgst=0;
                    $gstpi=0;
                    $cgst=$row['cgst'];
                    $sgst=$row['sgst'];
                    $tgst=$cgst+$sgst;
                    $sprice=$row['pro_sale_qty'];
                    $gstpi=$sprice*$tgst/100;
                    echo $total=$sprice+$gstpi;

                    ?>
                  </span>
                </h6>
              </div>
              <div class="new">
             
                  New
                </span>
        </a>
          </div>
        </div>
      </div>
      
            </a>
            <?php
        }
            ?>
          </div>
        </div>
  </section>

  <!-- end shop section -->

  <!-- info section -->

 <?php
include("footer.php");
 ?>
</body>

</html>