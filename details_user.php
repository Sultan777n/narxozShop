<?php 
	require_once 'db.php';
	if(isset($_GET['id'])){
		$item = getItem($_GET['id']);
	}
 ?>
 <!DOCTYPE html>
 <html>
 <head>
 	<meta charset="utf-8">
 	<meta name="viewport" content="width=device-width, initial-scale=1">
 	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
 	<title>Item detail</title>
 </head>
 <body>
 	<?php require_once 'db.php';
		require_once 'header.php'; 
		$item = getItem($_GET['item_id']);
 	?>
 	<div class="container">
 		<div class="row mt-3">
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
 		<div class="col-12">
	 	<div class="card mb-3" style="">
		  <div class="row g-0">
		    <div class="col-md-4">
		      <img src="..." class="img-fluid rounded-start" alt="...">
		    </div>
		    <div class="col-md-8">
		      <div class="card-body">
		        <h5 class="card-title"><?=$item['name']?></h5>
		        <p class="card-text"><?=$item['details']?></p>
			    <p class="card-text"><small class="text-body-secondary"><?=$item['amount']?></small></p>
		        <p class="card-text"><small class="text-body-secondary"><?=$item['country_name']?></small></p>
		        <p class="card-text"><small class="text-body-secondary"><?=$item['price']?></small></p>
		        <form action="addToBucket.php" method="post">
		        	<input type="hidden" name="item_id" value="<?=$item['id']?>">
			    	<div class="col-md-2">
				    	<input type="number" name="amount" class="col-3 form-control">
				    </div>
				   
				    	<button class="btn btn-success mt-2">Add to bucket</button>
				   <!-- check if (item added into bucket) then shoq this button -->				  
			    </form>
			    <form action="bucket.php" method="POST">
				    	<button class="btn btn-outline-success mt-2">Go to bucket</button>
				    </form>
		      </div>
		    </div>
		  </div>
	  	</div>
	  	</div>
	  </div>
	</div>
	<?php require_once 'footer.php'; ?>
 </body>
 </html>
 