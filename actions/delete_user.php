<?php

require_once "../config/conn.php";

$id=$_GET['id'];

$sql=$conn->prepare("DELETE FROM usuarios WHERE id=?");

$sql->execute([$id]);

header("Location: ../pages/admin_users.php");