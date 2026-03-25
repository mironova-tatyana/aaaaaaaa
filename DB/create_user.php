<?php
    session_start();

    $_SESSION['error'] = 'drgrhth';
    header("Location: index.php");
    exit();

    if (empty($_POST['login']) and empty($_POST['password'])) 
    {
        // echo 'Вы не передали данные';
        $_SESSION['error'] = 'Вы не передали данные';
        header('Location: index.php');
        exit();
    }else {
        var_dump($_POST);
    }
    
    if ($_SESSION["REQUEST METHOD"] ==='POST') {
        $login = $_POST['login'];
        $password = $_POST['password'];
    }

    else{

        require 'conection.php';

        $sql = "SELECT * FROM users WHERE login = '$login' AND password = '$passwd'";

    try{
        $sql = "CREATE TABLE IF NOT EXISTS users (".
            "id INTEGER PRIMARY KEY AUTOINCREMENT,".
            "login VARACHAR(20) NOT NULL UNIQUE,".
            "password VARCHAR(20) NOT NULL,".
            ");";
        $conn->exec($sql);
        echo "Database has been created";
        $sql = "INSERT INTO users (login, password) VALUES ('login', 'password');";
        echo $sql;
        $affectedRowsNumber = $conn->exec($sql);
        echo "Users created affectedRowsNumber";
    } catch (PDOException $e){
        echo "Connection failed: ". $e->getMessage();
    }
    $conn = null;
    }
