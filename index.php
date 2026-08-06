<?php 
    // -- [Operadores] --
    // $var1 xor $var2: retorna true se uma das opções for verdadeira, mas não ambas
    // $var1 <> $var2: retorna true se $var1 for diferente de $var2

    // -- [Variáveis] --
    // São definidas com um sifrão, exemplo:

    $variable = 'Hello World';

    // -- [Vetores] --

    // 1 - Array Numérico
    $numbers = Array (1, 2.1, 3.3);

    // 2 - Array Associativo
    $fruits = Array (
        'yellow' => 'Banana',
        'red' => 'Apple',
        'orange' => 'Orange'
    );

    // 3 - Array Misto
    $mixed = Array (1, 'Apple', 2, 'Banana');

    // 4 - Array Multidimencional
    $students = array (
        array ("Gabriel", 10, 9.4),
        array ("Gustavo", 9, 8)
    );
    
    // -- [Estruturas de Decisão] --
    // 1 - if
    // 2 - else
    // 3 - else if
    // 4 - switch

    // -- [Estruturas de Repetição] --
    // 1 - while
    // 2 - do while
    // 3 - for
    // 4 - foreach

    // -- [Funções] --
    $n1 = 0;
    $n2 = 1;

    $n3 = sum($n1, $n2);
    print_result($n3);

    function sum ($n1, $n2)
    {
        return $n1 + $n2;
    }

    function print_result ($n) 
    {
        echo 'O resultado da operação é: '. $n;
    }

    // -- [Conexões com Banco de Dados] --
    define('HOST', '127.0.0.1');
    define('PORT', '5432');
    define('DBNAME', 'test');
    define('USER', 'user');
    define('PASSWORD', 'test1234');

    try {
        $dsn = "pgsql:host=" . HOST . ";port=" . PORT . ";dbname=" . DBNAME;

        $conn = new PDO($dsn, USER, PASSWORD);

        echo "Conexão realizada com sucesso!";
    } catch (PDOException $e) {
        echo "A conexão falhou e retornou a seguinte mensagem de erro: " . $e->getMessage();
    }

    $conn = null;
?>

