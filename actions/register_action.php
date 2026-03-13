<?php

require_once "../config/conn.php";

$nome=$_POST['nome'];
$telefone=$_POST['telefone'];
$idade=$_POST['idade'];
$cpf=$_POST['cpf'];
$email=$_POST['email'];

$senha=password_hash($_POST['senha'],PASSWORD_DEFAULT);

$sql=$conn->prepare("INSERT INTO usuarios
(nome,telefone,idade,cpf,email,senha)
VALUES (?,?,?,?,?,?)");

$sql->execute([$nome,$telefone,$idade,$cpf,$email,$senha]);

header("Location: ../index.php");