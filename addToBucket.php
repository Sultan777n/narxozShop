<?php 
	if($_SERVER['REQUEST_METHOD']==='POST'){
		require_once 'db.php';
		if($_POST['amount'] > 0){
			try {
				if(addToBucket($_POST['item_id'], $_SESSION['user_id'], $_POST['amount'])){
					header("location:details_user.php?item_id=".$_POST['item_id']."&add_success");
				}else header("location:details_user.php?item_id=".$_POST['item_id']."&add_err");
			} catch (Exception $e) {
				header('location:login.php');	
			}
			
		}
	}
?>