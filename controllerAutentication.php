<?php
session_start();
$login = $_POST['login'];
$senha = $_POST['password'];

echo $login."<br>".$senha;

if ($login=='igor' && $senha=='123456'){
    $_SESSION['user'] = $login;
}

header("Location:index.php")
?>