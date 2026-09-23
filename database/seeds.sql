use JudoCare;

insert into usuario (tipo_usuario, nome, email, senha) values
('FAMILIA', 'Ana Souza', 'ana.souza@email.com', '123'),
('FAMILIA', 'Carlos Pereira', 'carlos.pereira@email.com', '123'),
('FAMILIA', 'Mariana Lopes', 'mariana.lopes@email.com', '123'),
('ACADEMIA', 'Dojo Caminho Suave', 'contato@dojocaminhosuave.com', '123'),
('ACADEMIA', 'Academia Tigre Branco', 'contato@tigrebroco.com', '123'),
('PSICOLOGO', 'Dr. João Martins', 'joao.martins@email.com', '123'),
('PSICOLOGO', 'Dra. Paula Rocha', 'paula.rocha@email.com', '123');

insert into familia (id_usuario, nome_responsavel, telefone, cidade, necessidades_especiais) values
(1, 'Ana Souza', '(51)99999-1111', 'Porto Alegre', 'TEA nível 1'),
(2, 'Carlos Pereira', '(51)98888-2222', 'Canoas', 'TEA nível 2'),
(3, 'Mariana Lopes', '(51)97777-3333', 'Novo Hamburgo', 'Dificuldades de socialização');

insert into crianca (id_familia, nome, idade, diagnostico) values
(1, 'Lucas Souza', 8, 'TEA nível 1'),
(1, 'Marina Souza', 6, 'TDAH'),
(2, 'Pedro Pereira', 10, 'TEA nível 2'),
(2, 'Rafael Pereira', 7, null),
(3, 'Beatriz Lopes', 9, 'Ansiedade social');

insert into academia (id_usuario, nome_fantasia, endereco, cidade, telefone) values
(4, 'Dojo Caminho Suave', 'Rua das Flores, 120', 'Porto Alegre', '(51)96666-1111'),
(5, 'Academia Tigre Branco', 'Av. Atlântica, 450', 'Capão da Canoa', '(51)95555-2222');

insert into professor (id_academia, nome, graduacao, especializacao) values
(1, 'Ricardo Sensei', 'Faixa Preta', 'Judô Infantil'),
(1, 'Fernanda Sensei', 'Faixa Marrom', 'Judô Inclusivo'),
(2, 'Lucas Sensei', 'Faixa Preta', 'Judô Competitivo');

insert into psicologo (id_usuario, crp, especialidades, cidade) values
(6, 'CRP-07/12345', 'Autismo Infantil', 'Porto Alegre'),
(7, 'CRP-07/67890', 'Psicologia do Esporte', 'Canoas');

insert into matricula (id_crianca, id_academia, data_matricula, status) values
(1, 1, '2025-01-10', 'ATIVA'),
(2, 1, '2025-01-15', 'ATIVA'),
(3, 2, '2025-02-01', 'ATIVA'),
(4, 1, '2025-02-10', 'INATIVA'),
(5, 2, '2025-03-01', 'ATIVA');

insert into acompanhamento (id_crianca, id_psicologo, observacoes, data_inicio) values
(1, 1, 'Boa adaptação às aulas em grupo', '2025-01-20'),
(2, 2, 'Trabalhar foco e disciplina', '2025-01-25'),
(3, 1, 'Sessões quinzenais', '2025-02-05'),
(4, 2, 'Avaliação inicial', '2025-02-12'),
(5, 1, 'Evolução social positiva', '2025-03-05');
