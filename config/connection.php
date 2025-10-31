<?php
$host = "localhost";
$dbname = "agenda";
$user = "root";
$pass = "";

try {
 // PDO -> É uma API para conexão de banco de dados
 $conn = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);

 // Ativar o modo de erros
 $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
 // Erro na conexão 
 $error = $e->getMessage();
 echo "Erro: $error";
}
