<?php

require_once "../config/conn.php";

$id=$_GET['id'];

$sql=$conn->prepare("SELECT * FROM usuarios WHERE id=?");
$sql->execute([$id]);

$user=$sql->fetch();

?>

<form action="../actions/update_user.php" method="POST">

<input type="hidden" name="id" value="<?=$user['id']?>">

<input type="text" name="nome" value="<?=$user['nome']?>">

<input type="email" name="email" value="<?=$user['email']?>">

<input type="text" name="telefone" value="<?=$user['telefone']?>">

<input type="text" name="cpf" value="<?=$user['cpf']?>">

<input type="password" name="senha" placeholder="Nova senha">

<button>Atualizar</button>

</form>