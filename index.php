<?php
    require_once("db.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <title>Narxoz Shop</title>
</head>
<body>
    <?php 
        require_once("header.php");
        $items = getAllItems();     
    ?>
    <div class="container" style="min-height:470px;">
        <div class="row mt-3">
            <div class="col-12">
                <?php 
                    if(isset($_GET['delete_success'])){
                ?>
                    <div class="alert alert-success" role="alert">
                        Item deleted successfullyyyy!
                    </div>
                    <?php
                    }
                    if(isset($_GET['login_success'])){
                        ?>
                        <div class="alert alert-success" role="alert">
                            Logged successfullyyyy!
                        </div>
                        <?php
                    }
                    if(isset($_SESSION['user_id'])){
                        if($user['role']==='admin'){
                            require_once 'index_adm.php';
                        }else require_once 'index_user.php';
                    } else require_once 'index_user.php';
                    
                
                ?>
                
            </div>
        </div>
    </div>
    <?php require_once("footer.php"); ?>
</body>
</html>