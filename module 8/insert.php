<?php

    try{
         $pdo = new PDO("mysql:host=localhost;dbname=fetajj","root","");

         $username = "Erela";

         $password = password_hash("mypassword",PASSWORD_DEFAULT);

         $sql = "INSERT INTO users(username,password)VALUES('$username','$password')";

         $pdo ->exec($sql);

         echo"New record created succesfully";

         $last_id = $pdo->lastInsertId();
        echo "New record created succesfully. Last inserted id is".$last_id;

        }catch(Exception $e){
            echo "Error creating record".$e->getMessage();
    }

?>