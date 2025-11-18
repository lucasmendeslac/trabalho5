<?php

require 'conexaoMysql.php';
$pdo = mysqlConnect();
$cep = $_GET['cep'] ?? '';

$sql = <<<'SQL'
  SELECT rua, bairro, cidade
  FROM endereco
  WHERE cep = ?
SQL;

try {
  $stmt = $pdo->prepare($sql);
  $stmt->execute([$cep]);
  $endereco = $stmt->fetch(PDO::FETCH_OBJ);
  
  header('Content-Type: application/json; charset=utf-8');
  echo json_encode($endereco);
}
catch (Exception $e) {
  exit('Falha inesperada: ' . $e->getMessage());
}
