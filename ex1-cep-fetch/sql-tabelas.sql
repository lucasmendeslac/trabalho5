CREATE TABLE endereco
(
   cep char(11) PRIMARY KEY,
   rua varchar(50),
   bairro varchar(50),
   cidade varchar(50)
) ENGINE=InnoDB;

INSERT INTO endereco VALUES ("38400-100", "Avenida Floriano Peixoto", "Centro", "Uberlândia");
INSERT INTO endereco VALUES ("38400-200", "Rua Tiradentes", "Fundinho", "Uberlândia");
INSERT INTO endereco VALUES ("38400-300", "Praça Lions Clube", "Osvaldo Rezende", "Uberlândia");