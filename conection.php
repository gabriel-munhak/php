<?php

    define('HOST', '127.0.0.1');
    define('PORT', '5432');
    define('DBNAME', 'test');
    define('USER', 'user');
    define('PASSWORD', 'psswd');

    try {
        $dsn = new PDO("mysql:host=". HOST . ";port=".PORT.";dbname=" . DBNAME .";user=" . USER . ";password=" . PASSWORD);
    } catch (PDOException $e) {
        echo 'A conexão falhou e retorno a seguinte mensagem de erro: ' .$e->getMessage();
    }

    $login = $_POST['login'];
    $pswd = $_POST['pswd'];

    $stmt = $dsn->prepare("Select * From Usuario Where login = :login And password =:password");
    $stmt->execute([':login' => $login, ':password' => $pswd]);

    $stmt = null;
    $dsn = null;