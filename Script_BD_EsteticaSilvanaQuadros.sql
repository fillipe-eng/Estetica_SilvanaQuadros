CREATE DATABASE ESQ;
USE ESQ;

CREATE TABLE Cliente(
	IdCliente INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
	Nome VARCHAR(75),
	Email VARCHAR(80),
	Senha VARCHAR(240)
);
CREATE TABLE Agendamentos (
    IdAgendamento INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
    Id_Cliente INT NOT NULL,
    Id_Funcionaria INT NOT NULL,
    Data_Agendamento DATE NOT NULL,
    Hora TIME NOT NULL,
    Servico VARCHAR(100) NOT NULL,
    FOREIGN KEY (Id_Cliente) REFERENCES cliente(IdCliente),
    FOREIGN KEY (Id_Funcionaria) REFERENCES Profissional(IdProfissional)
);
CREATE TABLE Profissional(
	IdProfissional INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
	NomeEsteta VARCHAR(75) NOT NULL
);
CREATE TABLE Procedimentos(
	Idprocedimento INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
	NomeProcedimento VARCHAR(70) NOT NULL,
	Valor DECIMAL(6,2) NOT NULL
);
CREATE TABLE avaliacoes (
    IdAvaliacao INT AUTO_INCREMENT PRIMARY KEY,
    Nome VARCHAR(75) NOT NULL,
    Nota INT NOT NULL CHECK (nota BETWEEN 1 AND 5),
    Comentario TEXT NOT NULL,
    Data TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE atendimentos (
    IdAtendimento INT AUTO_INCREMENT PRIMARY KEY,
    Id_Cliente INT,
    Data DATE,
    Servico VARCHAR(70),
    Profissional VARCHAR(75),
    FOREIGN KEY (Id_Cliente) REFERENCES cliente(IdCliente)
);



DELIMITER //

CREATE TRIGGER insere_atendimento_apos_agendamento
AFTER INSERT ON Agendamentos
FOR EACH ROW
BEGIN
    DECLARE nome_profissional VARCHAR(75);

  
    SELECT NomeEsteta INTO nome_profissional
    FROM Profissional
    WHERE IdProfissional = NEW.Id_Funcionaria;

   
    INSERT INTO atendimentos (Id_Cliente, Data, Servico, Profissional)
    VALUES (NEW.Id_Cliente, NEW.Data_Agendamento, NEW.Servico, nome_profissional);
END;
//

DELIMITER ;




/* 			ADICIONANDO DADOS			*/
INSERT INTO Profissional(NomeEsteta)
VALUES
		('Silvana Quadros');
        
INSERT INTO Procedimentos(NomeProcedimento, Valor)
VALUES 
		('Micropigmentação Labial', 500.00),
        ('Micropigmentação Sobrancelha', 500.00),
        ('Micropigmentação Delineador', 500.00),
        ('Alongamento de Cilios', 140.00),
        ('Brow Lumination', 130.00),
        ('Hidra Gloss', 120.00);

INSERT INTO Agendamentos (Id_Cliente, Id_Funcionaria, Data_Agendamento, Hora, Servico) 
VALUES
		(17, 1, '2025-06-11', '09:00:00', 'Micropigmentação Labial'),
		(21, 1, '2025-06-11', '12:00:00', 'Alongamento de Cilios'),
		(23, 1, '2025-06-11', '14:30:00', 'Alongamento de Cilios'),
		(24, 1, '2025-06-11', '15:20:00', 'Alongamento de Cilios'),
		(15, 1, '2025-06-11', '16:00:00', 'Micropigmentação Sobrancelha'),
		(19, 1, '2025-06-12', '10:00:00', 'Micropigmentação Sobrancelha'),
		(26, 1, '2025-06-12', '15:30:00', 'Brow Lumination'),
		(28, 1, '2025-06-13', '13:00:00', 'Hidra Gloss'),
		(18, 1, '2025-06-13', '15:00:00', 'Micropigmentação Sobrancelha'),
		(26, 1, '2025-06-14', '10:00:00', 'Micropigmentação Delineador');
        

        
/*		AÇÕES		*/
show tables;
show triggers;

select * from cliente;
select * from AGENDAMENTOS;
select * from atendimentos;

DELETE FROM cliente where IdCliente = 1;
DELETE FROM cliente where IdCliente != 1;