<!DOCTYPE html>
<html>

<head>

<title>Cadastro</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-5">

<div class="card p-4">

<h3>Criar Conta</h3>

<form action="actions/register_action.php" method="POST">

<input type="text" name="nome" class="form-control mb-2" placeholder="Nome">

<input type="text" name="telefone" class="form-control mb-2" placeholder="Telefone">

<input type="number" name="idade" class="form-control mb-2" placeholder="Idade">

<input type="text" name="cpf" class="form-control mb-2" placeholder="CPF">

<input type="email" name="email" class="form-control mb-2" placeholder="Email">

<input type="password" name="senha" class="form-control mb-2" placeholder="Senha">

<button class="btn btn-danger w-100">Cadastrar</button>

</form>

</div>

</div>

</div>

</div>

</body>

</html>