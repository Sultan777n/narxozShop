<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
	<title>Shopkz</title>
</head>
<body>
	<?php
		require_once('header.php');
	?>
	<div class="container" style="min-height:500px;">
		<div class="row">
			<div class="col-12">
				<div class="col-6 mx-auto">
				<form action="addproduct_process.php" method="post">
					<div class="mt-3">
						<div class="col-12">
							<label>Name:</label>
							<input type="text" class="form-control" name="name" placeholder="Input Name" required>
						</div>
					</div>
					<div class="mt-3">
						<div class="col-12">
							<label>Price:</label>
							<input type="number" class="form-control" name="price" placeholder="Input Price" required>
						</div>
					</div>
					<div class="mt-3">
						<div class="col-12">
							<label>Amount:</label>
							<input type="number" class="form-control" name="amount" placeholder="Input Amount" required>
						</div>
					</div>
					<div class="mt-3">
						<div class="col-12">
							<button class="btn btn-success">Add</button>
						</div>
					</div>
				</form>
				</div>
			</div>
		</div>
	</div>
	<?php require_once('footer.php'); ?>
</body>
</html>