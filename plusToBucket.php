<?php
if ($_SERVER['REQUEST_METHOD']==='POST') {

	require_once 'db.php'; 

        if(addToBucket($_POST['item_id'], $_SESSION['user_id'], 1)){
        header("location:bucket.php?item_id=".$_POST['item_id']."&add_success");
          }
        /*else {header("location:bucket.php?item_id=".$_POST['item_id']."&add_err");}
     /*if (isset($_POST['remove_from_cart'])) {
        removeFromCart($item_id, $_SESSION['user_id'], 1);
        header("Location: your_cart_page.php"); 
        exit();
    }*/
}
?>
