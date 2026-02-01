<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
	<title>Bucket</title>
</head>
<body>
	<?php 
		require_once 'db.php';
		require_once 'header.php'; 
		$buckets = getAllFromBucket($_SESSION['user_id']);
	?>
	<div class="container">
		<div class="row mt-3">
			<div class="col-12">
				<?php 
 				IF(isset($_GET['add_success'])){
 					    ?>
            <div class="alert alert-success" role="alert">
                Item added to bucket!
            </div>
            <?php
 				}
 				IF(isset($_GET['add_err'])){
 					    ?>
            <div class="alert alert-danger" role="alert">
                Item amount isnt correct!
            </div>
            <?php
 				}
 				IF(isset($_GET['authorization_first'])){
 					    ?>
            <div class="alert alert-danger" role="alert">
                Authorization first!
            </div>
            <?php
 				}
 			 ?>
				 <?php 
				 	foreach($buckets as $bucket){
				  ?>
			<div class="card mb-3" style="max-width: 540px;">
			  <div class="row g-0">
			    <div class="col-md-4">
			      <img src="..." class="img-fluid rounded-start" alt="...">
			    </div>
			    <div class="col-md-8">
			      <div class="card-body">
			        <h5 class="card-title"><?=$bucket['name']?></h5>
			        <h7 class="card-title"><?=$bucket['cost']?></h7>
			        <p class="card-text"><small class="text-body-secondary"><?=$bucket['price']." x ".$bucket['amount']?></small></p>
			        <form action="plusToBucket.php" method="post">
										<input type="hidden" name="item_id" value="<?= $item_id ?>">
    <div class="input-group">
        <button type="submit" name="add_to_cart" class="btn btn-primary">+</button>
        <button type="submit" name="remove_from_cart" class="btn btn-danger">-</button>
    </div>
					</form>
			      </div>
			    </div>
			  </div>
			  </div>
			  <?php } ?>	
			</div>
	  </div>
</div>
	<?php require_once 'footer.php'; ?>
</body>
</html>