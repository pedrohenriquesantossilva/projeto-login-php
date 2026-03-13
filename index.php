<?php session_start(); ?>

<!DOCTYPE html>
<html>

<head>

<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-4">

<div class="card p-4">

<h3 class="text-center">Login</h3>

<form action="actions/login_action.php" method="POST">

<input type="email" name="email" class="form-control mb-3" placeholder="Email">

<input type="password" name="senha" class="form-control mb-3" placeholder="Senha">

<button class="btn btn-danger w-100">Entrar</button>

</form>

<a href="registers.php">Criar conta</a>

</div>

</div>

</div>

</div>

</body>

</html>