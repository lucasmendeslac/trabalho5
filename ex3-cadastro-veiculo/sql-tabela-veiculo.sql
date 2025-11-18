-- Tabela veiculo para o Exercício 3
CREATE TABLE veiculo
(
   id INT AUTO_INCREMENT PRIMARY KEY,
   marca VARCHAR(50) NOT NULL,
   modelo VARCHAR(50) NOT NULL,
   ano INT NOT NULL,
   cor VARCHAR(30) NOT NULL,
   quilometragem INT DEFAULT 0
) ENGINE=InnoDB;
