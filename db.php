<?php
   session_start();
    try {   
        $connection = new PDO("mysql:host=localhost;dbname=shop;", "root", "");
    }
    catch (Exception $e) {
        echo "<h4 style='color:red';>" .$e->getMessage(). "</h4>";
    }

    function getAllItems(){
        global $connection;

        $query = $connection->prepare("
            SELECT p.id, p.name, p.price, p.amount, p.country_id, p.category, p.details, c.name as country_name, c.code 
            FROM products p 
            INNER JOIN countries c ON p.country_id = c.id;
        ");

        $query->execute();
        $result = $query->fetchAll();
        return $result;
    }

    function getAllCountries(){
        global $connection;

        $query = $connection->prepare("
            SELECT * FROM countries
        ");

        $query->execute();
        $result = $query->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }


    function getItem($id){
        global $connection;

        $query = $connection->prepare("
            SELECT p.id, p.name, p.price, p.amount, p.country_id, p.category, p.details, c.name as country_name, c.code 
            FROM products p 
            INNER JOIN countries c ON p.country_id = c.id 
            WHERE p.id = $id
        ");

        $query->execute();
        $result = $query->fetch(PDO::FETCH_ASSOC);
        return $result;
    }

    function addItem($name, $price, $amount, $countryId, $details){
        global $connection;
        $category = "simple";

        if  ($price >= 300000){   
            $category = "top";
        }else if ($price >= 100000){
            $category = "middle";
        } else $category="simple";
        
        $query = $connection->prepare("
            INSERT INTO products (id, name, price, amount, country_id, category, details)
            VALUES (NULL, :n, :p, :a, :c_id, :c, :d)
        ");

        $query->execute(array("n"=> $name,"p"=> $price,"a"=> $amount, "c_id"=>$countryId, "c"=> $category, "d"=>$details));
    }

    function editItem($name, $price, $amount, $id, $countryId, $details){  
        global $connection;
        $query = $connection -> prepare("
            UPDATE products SET name = :name, price = :price, amount = :amount, country_id = :cnt_id, details = :details
            WHERE id = :id
        ");
        $query->execute(["name"=>$name, "price"=>$price, "amount"=>$amount, "id"=>$id, "cnt_id"=>$countryId, "details"=>$details]);
        return true;
    }

    function deleteItem($id){
        global $connection;
        $query = $connection -> prepare("
            DELETE FROM products WHERE id = $id
        ");
        $query->execute();
        return true;
    }

    function addUser($name, $lastname, $login, $password){
        global $connection;
        $query = $connection->prepare("
            INSERT INTO users (name, lastname, login, password, role)
            VALUES (:name, :lastname, :login, :password, :role)
        ");
        try{
            $query->execute(array("name"=> $name,"lastname"=> $lastname, "login"=>$login, "password"=>$password, "role"=>'admin'));
        }
        catch(PDOException $e){
            return false;
        }
        return true;
    }

    function checkUser($login, $password){
        global $connection;
        $query = $connection->prepare("
            SELECT * FROM users WHERE login = :login and password = :password
        ");
        $query->execute(["login"=>$login, "password"=>$password]);
        $result = $query->fetch(PDO::FETCH_ASSOC); 
        return $result;
    }

    function getUser($id){
        global $connection;

        $query = $connection->prepare("
            SELECT * FROM users WHERE id = $id
        ");

        $query->execute();
        $result = $query->fetch(PDO::FETCH_ASSOC);
        return $result;
    }

    function updatePassword($password, $id){
        global $connection;
        $query = $connection->prepare("
            UPDATE users SET password = :password WHERE id = :id 
        ");
        $query->execute(["password"=>$password, 'id'=>$id]);
        return true;
    }

    function addToBucket($item_id, $user_id, $amount){
        global $connection;
        $checkItem = $connection->prepare("
                SELECT * FROM products WHERE amount >= :amount and id = :item_id
            ");
        $checkItem->execute(['amount'=>$amount, "item_id"=>$item_id]);
        $checkItemRes = $checkItem->fetch();
        if($checkItemRes != null){
            $checkBucket = $connection->prepare("
                    SELECT * FROM bucket WHERE item_id = :item_id and user_id=:user_id
                ");
            $checkBucket->execute(['item_id'=>$item_id, 'user_id'=>$user_id]);
            $checkBucketRes = $checkBucket->fetch();
            if($checkBucketRes != null){
                $updateBucket = $connection->prepare('
                        UPDATE bucket SET amount = amount + :amount where item_id = :item_id and user_id = :user_id
                    ');
                $updateBucket->execute(["amount"=>$amount, 'item_id'=>$item_id, 'user_id'=>$user_id]);
            }else {
            $addToBucket = $connection->prepare("
                    INSERT INTO bucket (item_id, user_id, amount)
                    VALUES (:item_id, :user_id, :amount)
                ");
            $addToBucket->execute(['item_id'=>$item_id, "user_id"=>$user_id, "amount"=>$amount]);
            }
            $updateProducts = $connection->prepare("
                    UPDATE products SET amount = amount - :amount
                    WHERE id = :id
                ");
            $updateProducts->execute(['amount'=>$amount, 'id'=>$item_id]);
            return true;
        } else return false;
    }

    function getAllFromBucket($user_id){
        global $connection;
        $query = $connection->prepare("
                SELECT b.amount, p.name, p.price, p.price*b.amount as cost FROM bucket b 
                INNER JOIN products p ON b.item_id = p.id 
                WHERE b.user_id = :user_id; 
            ");
        $query->execute(['user_id'=>$user_id]);
        $result = $query->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }
?>