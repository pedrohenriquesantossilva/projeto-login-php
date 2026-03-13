<?php

session_start();

require_once "../config/conn.php";

$email=$_POST['email'];
$senha=$_POST['senha'];

# LOGIN ADMIN FIXO

if($email=="admin@mega" && $senha=="102030"){

$_SESSION['usuario']="Administrador";
$_SESSION['tipo']="admin";

header("Location: ../pages/admin_users.php");
exit;

}

# LOGIN USUARIO

$sql=$conn->prepare("SELECT * FROM usuarios WHERE email=?");
$sql->execute([$email]);

$user=$sql->fetch();

if($user && password_verify($senha,$user['senha'])){

$_SESSION['usuario']=$user['nome'];
$_SESSION['tipo']="usuario";

header("Location: ../pages/dashboard.php");

}else{

echo "Login inválido";

}