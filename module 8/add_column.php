<?php

    try{
        $pdo = new PDO("mysql:host=localhost;dbname=testdb4","root","");

        $sql = "ALTER TABLE products ADD email VARCHAR(255)";

        $pdo ->exec($sql);

        echo"New record created succesfully";
        
    }catch(Exception $e){
        echo "Error creating record".$e->getMessage();
    }
?>