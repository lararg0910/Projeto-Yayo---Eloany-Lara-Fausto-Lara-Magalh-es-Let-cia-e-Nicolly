-- Trabalho Interdisciplinar – Banco de Dados
-- Nome do(s) aluno(s): Eloany Rodrigues Carvalho, Lara Gabriela Pereira Gomes Fausto, Lara Magalhães Rodrigues, Letícia Barros Silva e Nicolly Santana Alves
-- Turma: 2BII -- Título do projeto: Yayo

CREATE DATABASE Poyayo;
use Poyayo;

CREATE TABLE Usuarios (
    ID_Usuario INT PRIMARY key,
    Nome_completo VARCHAR(250) NOT NULL,
    Data_Nascimento DATE NOT NULL,
    Email VARCHAR(250) UNIQUE NOT NULL,
    Senha VARCHAR(250) NOT NULL
);

create table Publicacoes (
	ID_Publicacoes int not null auto_increment primary key,
    Data_Publicacoes date,
    Horario time,
    Conteudo varchar (255),
    Titulo varchar (255),
    Categoria varchar (255)
);

CREATE TABLE Administrador (
    ID_Administrador INT AUTO_INCREMENT PRIMARY KEY,
    Nome_completo VARCHAR(250) NOT NULL,
    Data_Nascimento DATE,
    Email VARCHAR(250) UNIQUE NOT NULL,
    Senha varchar(250) not null
);

create table Realiza(
   ID_Administrador int PRIMARY KEY AUTO_INCREMENT,
   ID_Publicacoes int ,
   FOREIGN KEY (ID_Administrador) REFERENCES Administrador(ID_Administrador),
   FOREIGN KEY (ID_Publicacoes) REFERENCES Publicacoes(ID_Publicacoes)
);

create table Avaliacao(
   id int PRIMARY KEY AUTO_INCREMENT,
   Nota int CHECK (nota<=5 and nota >= 0)
);

create table comentarios_avaliacao(
id_comentarios int primary key auto_increment,
data_publicacoes date,
texto varchar (250) NOT NULL,
ID_Usuario int,
ID_Publicacoes int,
id int,
FOREIGN KEY (ID_Usuario)  REFERENCES Usuarios (ID_Usuario),
FOREIGN KEY (ID_Publicacoes)  REFERENCES Publicacoes (ID_publicacoes),
FOREIGN KEY (id)  REFERENCES Avaliacao(id)
);

CREATE TABLE relatos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  idade INT,
  titulo VARCHAR(200) NOT NULL,
  historia TEXT NOT NULL,
  imagem VARCHAR(255),
  data_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
 
 ALTER TABLE comentarios_avaliacao ADD nome VARCHAR(100) NOT NULL;
