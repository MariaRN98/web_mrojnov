<?php
require 'constantes.php';
$dsn = 'mysql:host=HOST;dbname=BD;port=PORT';
        
//recogemos los valores de entrada
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $email = htmlspecialchars($_POST['email']);
    $pass = $_POST['pass'];
    //filtramos las entradas
    if(!filter_var($email, FILTER_VALIATION_EMAIL)){
        $error = 0;
        
    } elseif(strlen($pass) > 14) {
        $error = 1;
    }
    if(!$error){
        
try{
    $conexion = new PDO($dsn, USER, PASS);
    $query = 'SELECT * FROM usuarios WHERE email = :email';
    $values = [':email' => $email];
    $res = $pdo->prepare($query);
    $res->execute($values);
            
} catch (PDOException $ex) {
    $error = 2;
}
    }
 
}
?>

<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Project/PHP/PHPProject.php to edit this template
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title></title>
    </head>
    <body>
        <?php
        
        ?>
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
            <input type="text" name="email">
            <input type="password" name="pass">
            <input type="submit">
        </form>
    </body>
</html>

