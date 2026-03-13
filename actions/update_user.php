<?php

require_once "../config/conn.php";

$id=$_POST['id'];
$nome=$_POST['nome'];
$email=$_POST['email'];
$telefone=$_POST['telefone'];
$cpf=$_POST['cpf'];

if(!empty($_POST['senha'])){

$senha=password_hash($_POST['senha'],PASSWORD_DEFAULT);

$sql=$conn->prepare("UPDATE usuarios SET nome=?,email=?,telefone=?,cpf=?,senha=? WHERE id=?");

$sql->execute([$nome,$email,$telefone,$cpf,$senha,$id]);

}else{

$sql=$conn->prepare("UPDATE usuarios SET nome=?,email=?,telefone=?,cpf=? WHERE id=?");

$sql->execute([$nome,$email,$telefone,$cpf,$id]);

}

header("Location: ../pages/admin_users.php");