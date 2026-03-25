<?php
    try {
        $conn = new PDO("sqlite:sqlite");
    } catch (PDOException $e){
        echo "Connection failed: ". $e->getMessage();
    }