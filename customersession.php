<?php
if (isset($_SESSION['customer']))
{
    $email=$_SESSION['customer'];
    $selstudent="select * from customer_reg where emailid='$email'";
    $resstudent=mysqli_query($conn,$selstudent);
    $rowl=mysqli_fetch_array($resstudent);
    $cid=$rowl['cid'];
    $fullname=$rowl['fullname'];
    $address=$rowl['address'];
    $city=$rowl['city'];
    $mobileno=$rowl['mobileno'];
    $gender=$rowl['gender'];
    $dob=$rowl['dob'];
    $emailid=$rowl['emailid'];
    $status=$rowl['status'];
    $dateofreg=$rowl['dateofreg'];
}
else
{
    header("location:../../../login.php");
}
?>