<?php

require 'conexaoMysql.php';
$pdo = mysqlConnect();

// Recebe os dados do formulário via POST
$marca = $_POST['marca'] ?? '';
$modelo = $_POST['modelo'] ?? '';
$ano = $_POST['ano'] ?? 0;
$cor = $_POST['cor'] ?? '';
$quilometragem = $_POST['quilometragem'] ?? 0;

$sql = <<<'SQL'
  INSERT INTO veiculo (marca, modelo, ano, cor, quilometragem)
  VALUES (?, ?, ?, ?, ?)
SQL;

try {
  $stmt = $pdo->prepare($sql);
  $stmt->execute([$marca, $modelo, $ano, $cor, $quilometragem]);
  echo "Veículo cadastrado com sucesso!";
}
catch (Exception $e) {
  exit('Falha inesperada: ' . $e->getMessage());
}

?>
