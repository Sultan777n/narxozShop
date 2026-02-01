<?php 
	require_once('db.php');
	if($_SERVER['REQUEST_METHOD']==='POST'){
		if(isset($_POST)){
			addProduct($_POST['name'], $_POST['price'], $_POST['amount']);
		}
	}
	header('Location:index.php');
?>