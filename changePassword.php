<?php
    require_once("db.php");
    session_start();
    if($_SERVER['REQUEST_METHOD']==='POST'){
        if(isset($_POST['old_password']) && isset($_POST['new_password']) && isset($_POST['confirm_password'])){
            if(md5($_POST['old_password'])===$_SESSION['user_password']){
                if($_POST['new_password']===$_POST['confirm_password']){
                    if(updatePassword(md5($_POST['new_password']), $_SESSION['user_id'])){
                        header('Location:personal_page.php?change_success');
                    }
                } else header('Location:personal_page.php?confirm_error');
            }else header('Location:personal_page.php?password_error');
        }
    }

?>