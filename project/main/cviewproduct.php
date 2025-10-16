<?php
	include_once("conn.php");
	if(isset($_REQUEST['did']))
	{
		$id=$_REQUEST['did'];	
		$qry="delete from tblpro where productid=$id";
		mysqli_query($con,$qry) or die($qry);
	}
	if(isset($_REQUEST['btnLogout']))
	{
		session_destroy();
		header("clogin.php");
	}
	$qry="select * from tblpro p,tblcat c where p.categoryid=c.categoryid";

	if(isset($_REQUEST['btnhigh']))
	{
		$qry.=" order by price desc";
	}
	if(isset($_REQUEST['btnlow']))
	{
		$qry="SELECT * FROM tblpro p, tblcat c WHERE p.categoryid = c.categoryid ORDER BY price ";
	}
	if(isset($_REQUEST['btnname']))
	{
		$qry.=" order by title";
	}
	if(isset($_REQUEST['btnsearch']))
	{
		$sname=$_REQUEST['txtsname'];
		$qry.=" and title like '%$sname%'";
	}
	$res=mysqli_query($con,$qry) or die($qry);

	$qry=mysqli_query($con,"select * from tblpro p,tblcat c where p.categoryid=c.categoryid");
	if (isset($_REQUEST["btnCart"])){
		$uid=$_SESSION["uid"];
		$id=$_REQUEST["pid"];
		$date=date('Y-m-d');

		mysqli_query($con,"insert into tblorder values('null','$id','$date','$uid')");
		header("location:orders.php");
	}
?>
<html>
	<head>
	    <?php include "topscript.php" ?>
		
	</head>

	<body class="container-fluid text-dark bg-light">
		<?php include "nav.php" ?>
	
		<form method="post">
			<div class="col-md-6">
				<div class="row mt-5"></div>
			</div>
		</form>
	
		<h1 align="center" class="text-theme">Products Lists</h1>

		<div class="row">
		<?php
			while($x=mysqli_fetch_array($qry))
			{
		?>
			<div class="col-md-4 mb-4">
				<div class="card h-100 shadow-sm card-theme">
					<div class="d-flex justify-content-center align-items-center" style="height:220px;">
						<img src="images/<?php echo $x['img']?>" 
							 class="card-img-top" 
							 alt="<?php echo $x['title'] ?>" 
							 style="max-height:180px; max-width:90%; width:auto; object-fit:contain; border-radius:8px;">
					</div>
					<div class="card-body">
						<h5 class="card-title text-theme"><?php echo $x['title'] ?></h5>
						<p class="card-text">
							<strong>MRP:</strong> Rs. <?php echo $x['mrp'] ?><br>
							<strong>Price:</strong> Rs. <?php echo $x['price'] ?><br>
							<strong>Category:</strong> <?php echo $x['categoryid'] ?><br>
							<strong>Description:</strong> <?php echo $x['des'] ?>
						</p>
						<form method="post">
							<input type="hidden" name="pid" value="<?=$x["productid"]?>">
							<input type="submit" name="btnCart" class="btn btn-theme w-100" value="BUY NOW">
						</form>
					</div>
				</div>
			</div>
		<?php
			}
		?>
		</div>

		<?php include "footer.php" ?>
	</body>	
</html>
