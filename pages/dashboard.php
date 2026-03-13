<?php

require_once "../includes/auth.php";

?>

<!DOCTYPE html>
<html>

<head>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../css/style.css">

</head>

<body>

<nav class="navbar navbar-dark">

<div class="container-fluid">

<span class="navbar-brand">

Olá <?=$_SESSION['usuario']?>

</span>

<a href="../logout.php" class="btn btn-light">Sair</a>

</div>

</nav>

<div class="container mt-4">

<h3>Notícias do Mundo</h3>

<div class="news">

<h5>Tecnologia</h5>

<p>Inteligência Artificial cresce rapidamente e transforma o mercado de trabalho.</p>

</div>

<div class="news">

<h5>Economia</h5>

<p>Mercado global apresenta crescimento após avanços tecnológicos.</p>

</div>

<div class="news">

<h5>Ciência</h5>

<p>Novas descobertas sobre energia renovável podem mudar o futuro.</p>

</div>

<?php

if($_SESSION['tipo']=="admin"){

echo "<a href='usuarios.php' class='btn btn-dark mt-3'>Gerenciar Usuários</a>";

}

?>

</div>

</body>

</html>