<?php
  include("connection.php");
  include("customersession.php");
  //error_reporting(0);
  $email_esc = mysqli_real_escape_string($conn, $email);
  if(isset($_REQUEST['del']))
    {
      $delete = intval($_REQUEST['del']);
      $dellis = "delete from wishlist where wid=$delete and user_name='$email_esc'";
      mysqli_query($conn,$dellis);
      header('location: wishlist.php');
      exit();
    }
  if(isset($_REQUEST['cart']))
    {
      $wid = intval($_REQUEST['cart']);
      $sw = "select wishlist.psp_id, product_size_price.pro_sale_qty, product_entry.cgst, product_entry.sgst from wishlist join product_size_price on product_size_price.psp_id=wishlist.psp_id join product_entry on product_entry.pe_code=product_size_price.pe_code where wishlist.wid=$wid and wishlist.user_name='$email_esc'";
      $rw = mysqli_query($conn, $sw);
      if($wrow = mysqli_fetch_array($rw))
      {
        $psp_id = intval($wrow['psp_id']);
        $tgst = $wrow['cgst'] + $wrow['sgst'];
        $sprice = $wrow['pro_sale_qty'];
        $total_price = $sprice + ($sprice * $tgst / 100);
        $sct = "select * from c_cart where psp_id='$psp_id' and cc_status='cart' and cc_username='$email_esc'";
        $rct = mysqli_query($conn, $sct);
        if(mysqli_num_rows($rct) == 0)
        {
          $c = 100000;
          $rr = mysqli_query($conn, "select * from c_cart");
          while(mysqli_fetch_array($rr)) { $c++; }
          $code = "c" . $c;
          $insert = "insert into c_cart values(null,'$code','','$email_esc','$psp_id','1','$total_price','cart','','','','','','')";
          mysqli_query($conn, $insert);
        }
      }
      header('location: add_to_cart.php');
      exit();
    }
    //checkout coding
      
  ?>
  <!DOCTYPE html>
  <html>

  <head>
      <?php
      include("headcss.php");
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

    <section class="shop_section layout_padding">
      <div class="container">
        <center><a href="product.php" class="btn btn-success">Add To wishlist</a></center>
        <br>
        <table border="1" class="table">
          <tr>
            <!-- <th>id</th> -->
              <th>Image</th>
              <th>Product Name</th>
              <th>Sub Product Name</th>
              <th>Name</th>
              <th>Price</th>
              <th>Action</th>
  </tr>
          <?php
          $swish="select * from wishlist join product_size_price on product_size_price.psp_id=wishlist.psp_id join product_entry on product_entry.pe_code=product_size_price.pe_code join subproduct on subproduct.spid=product_entry.p_subid join product on product.pid=subproduct.sproductid where wishlist.user_name='$email_esc'";
          $rwish=mysqli_query($conn,$swish);
          while($row=mysqli_fetch_array($rwish))
          {
            $tgst=$row['cgst']+$row['sgst'];
            $sprice=$row['pro_sale_qty'];
            $price=$sprice+($sprice*$tgst/100);
              ?>
              <tr>
                <!-- <td><?php echo $row['wid'];?></td> -->
                  <td><img src="Adminpanel/pages/forms/product/<?php echo $row['product_image'];?>" height="50px" width="50px"></td>
                  <td><?php echo $row['productname'];?></td>
                  <td><?php echo $row['subproductname'];?></td>
                  <td><?php echo $row['pname'];?>-<?php echo $row['pcolor'];?></td>
                  <td><?php echo number_format($price,2);?>Rs.</td>
                  <td>
                    <a href="wishlist.php?cart=<?php echo $row['wid'];?>" class="btn btn-success">Add To Cart</a>
                    <a href="wishlist.php?del=<?php echo $row['wid'];?>" class="btn btn-danger" onClick="return confirm('Are You Sure Delete the wishlist Item?')">X</a>
                  </td>
          </tr>
  <?php

          }
          ?>
  </table>
      </div>
         </section>
    


    <!-- end shop section -->

    <!-- saving section -->

    <!-- end saving section -->

    <!-- why section -->

    
    <!-- end why section -->


    <!-- gift section -->

  
    <!-- end gift section -->


    <!-- contact section -->

  
    <!-- end contact section -->

    <!-- client section -->
    <!-- end client section -->

    <!-- info section -->

  <?php
  include("footer.php");
  ?>
  </body>

  </html>