
create database JudoCare;
use JudoCare;

create table usuario (
    id_usuario int not null auto_increment primary key,
    tipo_usuario enum('FAMILIA','ACADEMIA','PSICOLOGO') not null,
    nome varchar(100) not null,
    email varchar(100) not null unique,
    senha varchar(100) not null
);

create table familia (
    id_familia int not null auto_increment primary key,
    id_usuario int not null,
    nome_responsavel varchar(100) not null,
    telefone varchar(20),
    cidade varchar(100),
    necessidades_especiais text,
    foreign key (id_usuario) references usuario(id_usuario)
);

create table crianca (
    id_crianca int not null auto_increment primary key,
    id_familia int not null,
    nome varchar(100) not null,
    idade int not null,
    diagnostico text,
    foreign key (id_familia) references familia(id_familia)
);

create table academia (
    id_academia int not null auto_increment primary key,
    id_usuario int not null,
    nome_fantasia varchar(100) not null,
    endereco varchar(200),
    cidade varchar(100),
    telefone varchar(20),
    foreign key (id_usuario) references usuario(id_usuario)
);

create table professor (
    id_professor int not null auto_increment primary key,
    id_academia int not null,
    nome varchar(100) not null,
    graduacao varchar(50),
    especializacao text,
    foreign key (id_academia) references academia(id_academia)
);

create table psicologo (
    id_psicologo int not null auto_increment primary key,
    id_usuario int not null,
    crp varchar(20) not null,
    especialidades text,
    cidade varchar(100),
    foreign key (id_usuario) references usuario(id_usuario)
);
ALTER TABLE psicologo
	RENAME COLUMN especialidades TO especialidade;
ALTER TABLE psicologo
	ADD COLUMN nome VARCHAR(100) NOT NULL;

create table acompanhamento (
    id_acompanhamento int not null auto_increment primary key,
    id_crianca int not null,
    id_psicologo int not null,
    observacoes text,
    data_inicio date,
    foreign key (id_crianca) references crianca(id_crianca),
    foreign key (id_psicologo) references psicologo(id_psicologo)
);

ALTER TABLE acompanhamento
	ADD COLUMN descricao VARCHAR(100) NOT NULL;
ALTER TABLE acompanhamento
	MODIFY data_inicio date not null;
ALTER TABLE acompanhamento
    ADD COLUMN data_fim DATE;
ALTER TABLE acompanhamento
    ADD COLUMN status ENUM('EM_ANDAMENTO','CONCLUIDO') DEFAULT 'EM_ANDAMENTO';

create table matricula (
    id_matricula int not null auto_increment primary key,
    id_crianca int not null,
    id_academia int not null,
    data_matricula date,
    status enum('ATIVA','INATIVA') default 'ATIVA',
    foreign key (id_crianca) references crianca(id_crianca),
    foreign key (id_academia) references academia(id_academia)
);

ALTER TABLE matricula
	MODIFY data_matricula DATETIME
		DEFAULT CURRENT_TIMESTAMP;

USE JudoCare;
SELECT * FROM usuario;
SELECT * FROM crianca;
SELECT * FROM psicologo;
SELECT * FROM familia;
SELECT * FROM academia;
SELECT * FROM psicologo
                    where id_usuario = 7 LIMIT 1;
SELECT * FROM acompanhamento;
SELECT * FROM matricula;
SELECT 
	p.nome as psicologo,
    u.nome as usuario,
    u.email as email
from usuario u
inner join psicologo p
	on p.id_usuario=u.id_usuario;