<?php

require_once "../includes/auth.php";
require_once "../config/conn.php";

if($_SESSION['tipo']!="admin"){
die("Acesso negado");
}

$usuarios=$conn->query("SELECT * FROM usuarios");

?>
<!DOCTYPE html>

<html>

<head>

<title>Admin</title>

<link rel="stylesheet" href="../css/style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Painel Admin</h2>


<a href="../logout.php">Sair</a>


<table class="table">

<tr>
<th>ID</th>
<th>Nome</th>
<th>Email</th>
<th>Telefone</th>
<th>CPF</th>
<th>Ações</th>
</tr>

<?php foreach($usuarios as $u): ?>

<tr>

<td><?=$u['id']?></td>
<td><?=$u['nome']?></td>
<td><?=$u['email']?></td>
<td><?=$u['telefone']?></td>
<td><?=$u['cpf']?></td>

<td>

<a href="edit_user.php?id=<?=$u['id']?>">Editar</a>

<a href="../actions/delete_user.php?id=<?=$u['id']?>">Excluir</a>

</td>

</tr>

<?php endforeach ?>

</table>