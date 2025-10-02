<?php

session_start();

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Bem vindo ao HTML</h1>
        <?php
            if(isset($_SESSION["user"])){
                echo "<form action='controllerAutentication.php' method='post'>";
                echo "<table border=1 align='center'>";
                echo "<tr>";
                echo "<td colspan=2>";
            echo "Bem vindo ".$_SESSION["user"];
            echo "</td>";
            echo "</tr>";
            }

            echo "<tr>";
            echo "<td colspan=2 align='center'><input type='submit' value='Logar'></td>";
            echo "</tr>";
            echo "</table>";
        ?>
        
        <form action="controllerAutentication.php" method="post">
        <table border=1 align="center">
        <tr>
            <td>Login</td>
            <td><input type="text" name="login"></td>
        </tr>
        
        <tr>
            <td>Senha</td>
            <td><input type="password" name="password"></td>
        </tr>
        
        <tr>
            <td colspan=2 align="center"><input type="submit" name="submit" value="Logar"></td>
        </tr>
        </table>
        </form>

</body>
</html>