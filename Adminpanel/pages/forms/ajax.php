<?php
	include("connection.php");
	
	$id = $_REQUEST['field'];
	$value = $_REQUEST['query'];
	
	
	
	if($id == 'productid')
	{
	?>
	<label for="exampleInputEmail1">Sub product Name</label>
	<select name="txt_bnm" class="form-control" autofocus required autofocus>
		<option value="">Select Sub product</option>
		<?php 
		
		$sel12 = "select * from subproduct where sproductid = '$value'";
		$res12=mysqli_query($conn,$sel12);
		while($row12 = mysqli_fetch_array($res12))
		{
		?>
		<option value="<?php echo $row12['spid'] ?>"><?php echo $row12['subproductname'] ?></option>
		<?php
		}
		?>
	</select>
	
		<?php
		
	}
	
?>