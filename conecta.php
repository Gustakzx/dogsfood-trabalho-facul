<?php
$host = "sql303.infinityfree.com";
$db   = "if0_41884672_dogsfood";
$user = "if0_41884672";
$pass = "mp9pg5d7hjtiO";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro ao conectar: " . $e->getMessage());
}
?>