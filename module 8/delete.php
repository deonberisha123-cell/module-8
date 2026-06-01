<?php

    try{
        $pdo = new PDO("mysql:host=localhost;dbname=testdb4","root","");

        $sql = "ALTER TABLE products DROP COLUMN name";

        $pdo ->exec($sql);

        echo" record deleted succesfully";
        
    }catch(Exception $e){
        echo "Error deleting record".$e->getMessage();
    }
?>