-- ============================================================================
-- Script SQL de Carga Inicial de Dados - UniCaronas
-- Compatível com database/schema_modelo_logico.sql (MySQL 8+ / PostgreSQL)
--
-- Resumo da Carga:
--   - 5 instituições de ensino superior/técnico do Espírito Santo
--   - 15 cursos (3 por instituição)
--   - 50 usuários (exatamente 10 usuários por instituição)
--   - 15 motoristas (3 motoristas a cada 10 usuários por instituição)
--   - 37 passageiros (35 exclusivos + 2 motoristas que também atuam como passageiros)
--   - 18 veículos (todos os 15 motoristas possuem veículo; 3 possuem 2 veículos)
--   - 15 contratos coletivos (rotas semestrais ofertadas pelos motoristas)
--   - 30 contratos individuais (vínculos de passageiros com as rotas)
--   - 30 caronas (realizadas e agendadas vinculadas aos contratos coletivos)
-- ============================================================================

-- 1. Carga da tabela instituicao (5 instituições)
INSERT INTO instituicao (
    id_instituicao, nome, cnpj, cod_inep, cod_mec, email, telefone, ativa,
    pais, uf, municipio, bairro, rua, num_residencia, cep
) VALUES
(1, 'IFES - Campus Serra', '10838653000106', '32000001', '1001', 'contato@serra.ifes.edu.br', '(27) 3357-7500', TRUE, 'Brasil', 'ES', 'Serra', 'Manguinhos', 'Rodovia ES-010, Km 6,5', 'S/N', '29173087'),
(2, 'UFES - Campus Goiabeiras', '32479123000143', '32000002', '1002', 'reitoria@ufes.br', '(27) 4009-2200', TRUE, 'Brasil', 'ES', 'Vitória', 'Goiabeiras', 'Av. Fernando Ferrari', '514', '29075910'),
(3, 'UVV - Universidade Vila Velha', '27054321000188', '32000003', '1003', 'atendimento@uvv.br', '(27) 3421-2000', TRUE, 'Brasil', 'ES', 'Vila Velha', 'Boa Vista', 'Av. Comissário José Dantas de Melo', '21', '29102920'),
(4, 'IFES - Campus Vitória', '10838653000297', '32000004', '1004', 'contato@vitoria.ifes.edu.br', '(27) 3331-2110', TRUE, 'Brasil', 'ES', 'Vitória', 'Jucutuquara', 'Av. Vitória', '1729', '29040780'),
(5, 'UCL - Faculdade do Centro Leste', '36401234000155', '32000005', '1005', 'secretaria@ucl.br', '(27) 3434-0100', TRUE, 'Brasil', 'ES', 'Serra', 'Manguinhos', 'Rodovia ES-010, Km 6', '100', '29173087');

-- 2. Carga da tabela curso (15 cursos, 3 por instituição)
INSERT INTO curso (id_curso, nome_curso, ativo, id_instituicao) VALUES
(1, 'Sistemas de Informação', TRUE, 1),
(2, 'Engenharia Mecânica', TRUE, 1),
(3, 'Engenharia de Controle e Automação', TRUE, 1),
(4, 'Engenharia Civil', TRUE, 2),
(5, 'Ciência da Computação', TRUE, 2),
(6, 'Arquitetura e Urbanismo', TRUE, 2),
(7, 'Direito', TRUE, 3),
(8, 'Medicina Veterinária', TRUE, 3),
(9, 'Administração', TRUE, 3),
(10, 'Engenharia Elétrica', TRUE, 4),
(11, 'Engenharia Sanitária e Ambiental', TRUE, 4),
(12, 'Matemática', TRUE, 4),
(13, 'Engenharia de Produção', TRUE, 5),
(14, 'Sistemas de Informação', TRUE, 5),
(15, 'Análise e Desenvolvimento de Sistemas', TRUE, 5);

-- 3. Carga da tabela usuario (50 usuários: 10 por instituição)
-- Senha padrão de teste para todos os usuários (hash bcrypt Laravel de '12345678')
INSERT INTO usuario (
    id_usuario, nome, idade, email_institucional, senha, telefone, sexo, matricula, ativo,
    pais, uf, municipio, bairro, rua, num_residencia, cep, id_curso
) VALUES
-- Instituição 1: IFES - Campus Serra (id_usuario 1 a 10)
(1, 'Marcos Alves', 22, 'marcos.alves@aluno.ifes.edu.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99812-4410', 'M', '202310492', TRUE, 'Brasil', 'ES', 'Serra', 'Laranjeiras', 'Residencial Alameda, Bloco B', '204', '29165010', 1),
(2, 'Ana Souza', 20, 'ana.souza@aluno.ifes.edu.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 98888-4321', 'F', '202312678', TRUE, 'Brasil', 'ES', 'Serra', 'Laranjeiras', 'Rua das Acácias', '45', '29165010', 2),
(3, 'André Costa', 23, 'andre.costa@aluno.ifes.edu.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99701-1122', 'M', '202210331', TRUE, 'Brasil', 'ES', 'Serra', 'Colina de Laranjeiras', 'Rua Monte Serrat', '180', '29167090', 1),
(4, 'Beatriz Oliveira', 21, 'beatriz.oliveira@aluno.ifes.edu.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99822-3344', 'F', '202310510', TRUE, 'Brasil', 'ES', 'Serra', 'Morada de Laranjeiras', 'Av. Paulo Pereira Gomes', '520', '29166828', 3),
(5, 'Gabriel Ribeiro', 19, 'gabriel.ribeiro@aluno.ifes.edu.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99733-4455', 'M', '202410105', TRUE, 'Brasil', 'ES', 'Serra', 'Bairro de Fátima', 'Rua José de Alencar', '78', '29160790', 1),
(6, 'Larissa Nunes', 22, 'larissa.nunes@aluno.ifes.edu.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99644-5566', 'F', '202210884', TRUE, 'Brasil', 'ES', 'Serra', 'Laranjeiras', 'Residencial Alameda, Bloco A', '102', '29165010', 2),
(7, 'Bruno Nogueira', 24, 'bruno.nogueira@aluno.ifes.edu.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99555-6677', 'M', '202110772', TRUE, 'Brasil', 'ES', 'Serra', 'Manguinhos', 'Av. Atapoã', '310', '29173035', 3),
(8, 'Camila Martins', 20, 'camila.martins@aluno.ifes.edu.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99466-7788', 'F', '202310901', TRUE, 'Brasil', 'ES', 'Serra', 'Valparaíso', 'Rua Brasília', '95', '29165820', 1),
(9, 'Rafael Santos', 21, 'rafael.santos@aluno.ifes.edu.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99377-8899', 'M', '202311002', TRUE, 'Brasil', 'ES', 'Serra', 'Colina de Laranjeiras', 'Rua Mestre Álvaro', '210', '29167082', 2),
(10, 'Juliana Castro', 19, 'juliana.castro@aluno.ifes.edu.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99288-9900', 'F', '202410299', TRUE, 'Brasil', 'ES', 'Serra', 'Jardim Limoeiro', 'Rua São Pedro', '64', '29164140', 3),

-- Instituição 2: UFES - Campus Goiabeiras (id_usuario 11 a 20)
(11, 'Carlos Mendes', 24, 'carlos.mendes@edu.ufes.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99911-2233', 'M', '202110987', TRUE, 'Brasil', 'ES', 'Vitória', 'Jardim da Penha', 'Rua Darcy Grijó', '140', '29060500', 4),
(12, 'Mariana Rocha', 22, 'mariana.rocha@edu.ufes.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99821-3344', 'F', '202210445', TRUE, 'Brasil', 'ES', 'Vitória', 'Jardim Camburi', 'Rua Carlos Martins', '812', '29090060', 6),
(13, 'Lucas Ferreira', 21, 'lucas.ferreira@edu.ufes.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99731-4455', 'M', '202310663', TRUE, 'Brasil', 'ES', 'Vitória', 'Mata da Praia', 'Av. Nicolau Von Schilgen', '220', '29065380', 5),
(14, 'João Silva', 21, 'joao.silva@edu.ufes.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99999-1234', 'M', '202412345', TRUE, 'Brasil', 'ES', 'Vila Velha', 'Praia da Costa', 'Rua das Palmeiras', '150', '29101345', 4),
(15, 'Fernanda Lima', 20, 'fernanda.lima@edu.ufes.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99641-5566', 'F', '202311209', TRUE, 'Brasil', 'ES', 'Vitória', 'Mata da Praia', 'Rua Eugenílio Ramos', '330', '29066260', 5),
(16, 'Thiago Almeida', 23, 'thiago.almeida@edu.ufes.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99551-6677', 'M', '202211098', TRUE, 'Brasil', 'ES', 'Vitória', 'Enseada do Suá', 'Rua Clóvis Machado', '115', '29050540', 4),
(17, 'Isabela Moraes', 19, 'isabela.moraes@edu.ufes.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99461-7788', 'F', '202410788', TRUE, 'Brasil', 'ES', 'Vitória', 'Bento Ferreira', 'Av. César Hilal', '405', '29050656', 6),
(18, 'Rodrigo Teixeira', 22, 'rodrigo.teixeira@edu.ufes.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99371-8899', 'M', '202211432', TRUE, 'Brasil', 'ES', 'Vitória', 'Maruípe', 'Rua José Machado de Paula', '88', '29043090', 5),
(19, 'Sofia Carvalho', 20, 'sofia.carvalho@edu.ufes.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99281-9900', 'F', '202311876', TRUE, 'Brasil', 'ES', 'Vitória', 'Praia do Canto', 'Rua Aleixo Netto', '510', '29055260', 6),
(20, 'Henrique Duarte', 21, 'henrique.duarte@edu.ufes.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99191-0011', 'M', '202311990', TRUE, 'Brasil', 'ES', 'Vitória', 'Jardim Camburi', 'Rua Filogônio Motta', '275', '29090320', 4),

-- Instituição 3: UVV - Universidade Vila Velha (id_usuario 21 a 30)
(21, 'Pedro Henrique', 23, 'pedro.henrique@aluno.uvv.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99920-1122', 'M', '202230101', TRUE, 'Brasil', 'ES', 'Vila Velha', 'Itapuã', 'Av. Jair de Andrade', '310', '29101700', 7),
(22, 'Carolina Vieira', 21, 'carolina.vieira@aluno.uvv.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99830-2233', 'F', '202330202', TRUE, 'Brasil', 'ES', 'Vila Velha', 'Praia da Costa', 'Av. Champagnat', '640', '29100010', 8),
(23, 'Matheus Gomes', 22, 'matheus.gomes@aluno.uvv.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99740-3344', 'M', '202230303', TRUE, 'Brasil', 'ES', 'Vila Velha', 'Coqueiral de Itaparica', 'Rua Santa Catarina', '190', '29102340', 9),
(24, 'Amanda Barros', 20, 'amanda.barros@aluno.uvv.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99650-4455', 'F', '202330404', TRUE, 'Brasil', 'ES', 'Vila Velha', 'Centro', 'Rua Henrique Moscoso', '412', '29100020', 7),
(25, 'Felipe Cardoso', 24, 'felipe.cardoso@aluno.uvv.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99560-5566', 'M', '202130505', TRUE, 'Brasil', 'ES', 'Vila Velha', 'Praia de Itaparica', 'Av. Estudante José Júlio de Souza', '890', '29102010', 9),
(26, 'Leticia Pires', 19, 'leticia.pires@aluno.uvv.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99470-6677', 'F', '202430606', TRUE, 'Brasil', 'ES', 'Vila Velha', 'Glória', 'Rua Santa Rosa', '77', '29122110', 8),
(27, 'Gustavo Freitas', 22, 'gustavo.freitas@aluno.uvv.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99380-7788', 'M', '202230707', TRUE, 'Brasil', 'ES', 'Vila Velha', 'Divino Espírito Santo', 'Rua São Paulo', '134', '29107150', 7),
(28, 'Natalia Correia', 21, 'natalia.correia@aluno.uvv.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99290-8899', 'F', '202330808', TRUE, 'Brasil', 'ES', 'Vila Velha', 'Ibes', 'Av. Carlos Lindenberg', '1120', '29108200', 8),
(29, 'Vinicius Ramos', 20, 'vinicius.ramos@aluno.uvv.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99100-9900', 'M', '202330909', TRUE, 'Brasil', 'ES', 'Vila Velha', 'Novo México', 'Rua Sérgio Cardoso', '55', '29104020', 9),
(30, 'Bianca Azevedo', 22, 'bianca.azevedo@aluno.uvv.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99010-1010', 'F', '202231010', TRUE, 'Brasil', 'ES', 'Vila Velha', 'Itapuã', 'Rua Rio Grande do Sul', '248', '29101560', 7),

-- Instituição 4: IFES - Campus Vitória (id_usuario 31 a 40)
(31, 'Daniel Pratti', 22, 'daniel.pratti@aluno.ifes.edu.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99931-1122', 'M', '202240101', TRUE, 'Brasil', 'ES', 'Vitória', 'Jucutuquara', 'Rua Barão de Itapemirim', '92', '29040410', 10),
(32, 'Helena Rezende', 21, 'helena.rezende@aluno.ifes.edu.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99841-2233', 'F', '202340202', TRUE, 'Brasil', 'ES', 'Vitória', 'Bento Ferreira', 'Rua Chafic Murad', '215', '29050670', 11),
(33, 'Eduardo Monteiro', 23, 'eduardo.monteiro@aluno.ifes.edu.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99751-3344', 'M', '202140303', TRUE, 'Brasil', 'ES', 'Cariacica', 'Campo Grande', 'Av. Expedito Garcia', '430', '29146200', 12),
(34, 'Clara Bastos', 19, 'clara.bastos@aluno.ifes.edu.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99661-4455', 'F', '202440404', TRUE, 'Brasil', 'ES', 'Vitória', 'Santa Lúcia', 'Rua João da Cruz', '165', '29056210', 10),
(35, 'Leonardo Cunha', 20, 'leonardo.cunha@aluno.ifes.edu.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99571-5566', 'M', '202340505', TRUE, 'Brasil', 'ES', 'Vitória', 'Consolação', 'Rua Sebastião Tourinho', '48', '29045560', 11),
(36, 'Patricia Lopes', 22, 'patricia.lopes@aluno.ifes.edu.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99481-6677', 'F', '202240606', TRUE, 'Brasil', 'ES', 'Vitória', 'Fradinhos', 'Rua Antônio Ataíde', '19', '29042520', 12),
(37, 'Caio Machado', 21, 'caio.machado@aluno.ifes.edu.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99391-7788', 'M', '202340707', TRUE, 'Brasil', 'ES', 'Cariacica', 'Itacibá', 'Rua Manoel Joaquim dos Santos', '110', '29150210', 10),
(38, 'Renata Dias', 20, 'renata.dias@aluno.ifes.edu.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99201-8899', 'F', '202340808', TRUE, 'Brasil', 'ES', 'Vitória', 'Ilha de Santa Maria', 'Rua João Santos Filho', '302', '29051145', 11),
(39, 'Igor Barbosa', 24, 'igor.barbosa@aluno.ifes.edu.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99111-9900', 'M', '202140909', TRUE, 'Brasil', 'ES', 'Vitória', 'Maruípe', 'Av. Maruípe', '980', '29043000', 12),
(40, 'Yasmin Araújo', 19, 'yasmin.araujo@aluno.ifes.edu.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99021-1010', 'F', '202441010', TRUE, 'Brasil', 'ES', 'Vitória', 'Monte Belo', 'Rua Virgínio Correia', '71', '29053330', 10),

-- Instituição 5: UCL - Faculdade do Centro Leste (id_usuario 41 a 50)
(41, 'Rafael Pratti', 23, 'rafael.pratti@aluno.ucl.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99942-1122', 'M', '202250101', TRUE, 'Brasil', 'ES', 'Serra', 'Jardim Limoeiro', 'Av. Norte Sul', '600', '29164140', 13),
(42, 'Tárcio Fernandes', 24, 'tarcio.fernandes@aluno.ucl.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99852-2233', 'M', '202150202', TRUE, 'Brasil', 'ES', 'Serra', 'Laranjeiras', 'Av. Central', '1250', '29165130', 14),
(43, 'Paulo Gustavo', 22, 'paulo.gustavo@aluno.ucl.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99762-3344', 'M', '202250303', TRUE, 'Brasil', 'ES', 'Serra', 'Jacaraípe', 'Av. Abdo Saad', '780', '29175525', 15),
(44, 'André Ulhoa', 21, 'andre.ulhoa@aluno.ucl.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99672-4455', 'M', '202350404', TRUE, 'Brasil', 'ES', 'Serra', 'Bicanga', 'Rua Vitória', '142', '29164810', 13),
(45, 'Gustavo da Paz', 22, 'gustavo.paz@aluno.ucl.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99582-5566', 'M', '202250505', TRUE, 'Brasil', 'ES', 'Serra', 'Portal de Jacaraípe', 'Rua das Orquídeas', '38', '29173710', 14),
(46, 'Luana Santana', 20, 'luana.santana@aluno.ucl.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99492-6677', 'F', '202350606', TRUE, 'Brasil', 'ES', 'Serra', 'Feu Rosa', 'Rua Vitória Régia', '84', '29172180', 15),
(47, 'Diego Tavares', 25, 'diego.tavares@aluno.ucl.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99302-7788', 'M', '202150707', TRUE, 'Brasil', 'ES', 'Serra', 'Vila Nova de Colares', 'Av. Colares Júnior', '455', '29172810', 13),
(48, 'Vanessa Moura', 19, 'vanessa.moura@aluno.ucl.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99212-8899', 'F', '202450808', TRUE, 'Brasil', 'ES', 'Serra', 'Civít II', 'Rua Euclides da Cunha', '120', '29168070', 14),
(49, 'Murilo Siqueira', 21, 'murilo.siqueira@aluno.ucl.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99122-9900', 'M', '202350909', TRUE, 'Brasil', 'ES', 'Serra', 'Serra Dourada II', 'Av. Jacaraípe', '290', '29171340', 15),
(50, 'Tainá Rodrigues', 20, 'taina.rodrigues@aluno.ucl.br', '$2y$12$AY4WiqwvweqlqAjtqZgkZOHzJT..FLBRpUjGf.hn9WP/o0hBbEjBS', '(27) 99032-1010', 'F', '202351010', TRUE, 'Brasil', 'ES', 'Serra', 'Novo Horizonte', 'Rua Gaivota', '61', '29163310', 13);

-- 4. Carga da tabela motorista (15 motoristas: 3 para cada 10 usuários de cada instituição)
INSERT INTO motorista (id_motorista, num_cnh, id_usuario) VALUES
-- Instituição 1 (IFES Serra): usuários 1, 2, 3
(1, '04512398761', 1),
(2, '04512398762', 2),
(3, '04512398763', 3),
-- Instituição 2 (UFES Goiabeiras): usuários 11, 12, 13
(4, '04512398760', 11),
(5, '04512398765', 12),
(6, '04512398766', 13),
-- Instituição 3 (UVV): usuários 21, 22, 23
(7, '04512398767', 21),
(8, '04512398768', 22),
(9, '04512398769', 23),
-- Instituição 4 (IFES Vitória): usuários 31, 32, 33
(10, '04512398770', 31),
(11, '04512398771', 32),
(12, '04512398772', 33),
-- Instituição 5 (UCL): usuários 41, 42, 43
(13, '04512398773', 41),
(14, '04512398774', 42),
(15, '04512398775', 43);

-- 5. Carga da tabela passageiro (37 passageiros: 35 exclusivos + 2 motoristas com duplo papel RF11)
INSERT INTO passageiro (id_passageiro, id_usuario) VALUES
-- Duplo papel (usuários 1 e 21 atuam também como passageiros)
(1, 1),
(2, 21),
-- Passageiros da Instituição 1 (usuários 4 a 10)
(3, 4),
(4, 5),
(5, 6),
(6, 7),
(7, 8),
(8, 9),
(9, 10),
-- Passageiros da Instituição 2 (usuários 14 a 20)
(10, 14),
(11, 15),
(12, 16),
(13, 17),
(14, 18),
(15, 19),
(16, 20),
-- Passageiros da Instituição 3 (usuários 24 a 30)
(17, 24),
(18, 25),
(19, 26),
(20, 27),
(21, 28),
(22, 29),
(23, 30),
-- Passageiros da Instituição 4 (usuários 34 a 40)
(24, 34),
(25, 35),
(26, 36),
(27, 37),
(28, 38),
(29, 39),
(30, 40),
-- Passageiros da Instituição 5 (usuários 44 a 50)
(31, 44),
(32, 45),
(33, 46),
(34, 47),
(35, 48),
(36, 49),
(37, 50);

-- 6. Carga da tabela veiculo (18 veículos vinculados aos 15 motoristas)
INSERT INTO veiculo (id_carro, fabricante, modelo, cor, placa, ano, id_motorista) VALUES
(1, 'Honda', 'Honda City', 'Branco', 'ABC-1D23', 2021, 1),
(2, 'Chevrolet', 'Onix', 'Prata', 'DEF-4G56', 2022, 1),
(3, 'Hyundai', 'HB20', 'Prata', 'RTY-8J21', 2021, 2),
(4, 'Toyota', 'Corolla', 'Preto', 'QWE-2R45', 2020, 3),
(5, 'Honda', 'Civic', 'Cinza', 'MKS-7L12', 2022, 4),
(6, 'Volkswagen', 'Polo', 'Branco', 'KLM-9C12', 2023, 5),
(7, 'Fiat', 'Argo', 'Cinza', 'OPL-3D88', 2021, 6),
(8, 'Hyundai', 'HB20S', 'Vermelho', 'ASD-7K89', 2019, 7),
(9, 'Renault', 'Kwid', 'Branco', 'VBN-5F19', 2022, 8),
(10, 'Nissan', 'Versa', 'Cinza', 'MNB-7A34', 2021, 9),
(11, 'Peugeot', '208', 'Azul', 'ZXC-1E77', 2023, 10),
(12, 'Honda', 'Fit', 'Prata', 'HJK-6B90', 2020, 11),
(13, 'Citroën', 'C3', 'Branco', 'TGB-4N55', 2022, 12),
(14, 'Ford', 'Ka', 'Branco', 'YUI-2M41', 2020, 13),
(15, 'Volkswagen', 'Gol', 'Prata', 'QAZ-9W11', 2019, 14),
(16, 'Hyundai', 'Creta', 'Branco', 'PLK-8R22', 2023, 15),
(17, 'Fiat', 'Cronos', 'Preto', 'GHJ-3T44', 2022, 4),
(18, 'Toyota', 'Yaris', 'Prata', 'BNM-6P88', 2021, 10);

-- 7. Carga da tabela contrato_coletivo (15 contratos coletivos, 1 por motorista)
-- id_contrato_individual começa como NULL e é atualizado após a carga de contrato_individual.
INSERT INTO contrato_coletivo (
    id_contrato, vagas_disponiveis, valor_total_estimado, origem, destino, id_motorista, id_contrato_individual
) VALUES
(1, 2, 26.00, 'Residencial Alameda, Laranjeiras', 'IFES - Campus Serra', 1, NULL),
(2, 2, 22.00, 'Parque Residencial Laranjeiras', 'IFES - Campus Serra', 2, NULL),
(3, 1, 24.00, 'Colina de Laranjeiras', 'IFES - Campus Serra', 3, NULL),
(4, 2, 26.00, 'Jardim da Penha', 'UFES - Campus Goiabeiras', 4, NULL),
(5, 2, 24.00, 'Jardim Camburi', 'UFES - Campus Goiabeiras', 5, NULL),
(6, 2, 28.00, 'Mata da Praia', 'UFES - Campus Goiabeiras', 6, NULL),
(7, 2, 20.00, 'Itapuã', 'UVV - Universidade Vila Velha', 7, NULL),
(8, 2, 18.00, 'Praia da Costa', 'UVV - Universidade Vila Velha', 8, NULL),
(9, 2, 22.00, 'Coqueiral de Itaparica', 'UVV - Universidade Vila Velha', 9, NULL),
(10, 2, 24.00, 'Jucutuquara', 'IFES - Campus Vitória', 10, NULL),
(11, 2, 25.00, 'Bento Ferreira', 'IFES - Campus Vitória', 11, NULL),
(12, 2, 30.00, 'Campo Grande, Cariacica', 'IFES - Campus Vitória', 12, NULL),
(13, 2, 23.00, 'Jardim Limoeiro', 'UCL - Faculdade do Centro Leste', 13, NULL),
(14, 2, 24.00, 'Laranjeiras', 'UCL - Faculdade do Centro Leste', 14, NULL),
(15, 2, 26.00, 'Jacaraípe', 'UCL - Faculdade do Centro Leste', 15, NULL);

-- 8. Carga da tabela contrato_individual (30 contratos individuais; id_passageiro é UNIQUE)
INSERT INTO contrato_individual (
    id_contrato_individual, data_contratacao, status, valor, id_passageiro, id_contrato
) VALUES
(1, '2026-02-03', 'Ativo', 6.50, 3, 1),
(2, '2026-02-03', 'Ativo', 6.50, 4, 1),
(3, '2026-02-04', 'Ativo', 5.50, 5, 2),
(4, '2026-02-04', 'Ativo', 5.50, 6, 2),
(5, '2026-02-05', 'Ativo', 6.00, 7, 3),
(6, '2026-02-05', 'Pendente', 6.00, 8, 3),
(7, '2026-02-06', 'Ativo', 6.50, 10, 4),
(8, '2026-02-06', 'Ativo', 6.50, 11, 4),
(9, '2026-02-07', 'Ativo', 6.00, 12, 5),
(10, '2026-02-07', 'Ativo', 6.00, 13, 5),
(11, '2026-02-08', 'Ativo', 7.00, 14, 6),
(12, '2026-02-08', 'Cancelado', 7.00, 15, 6),
(13, '2026-02-09', 'Ativo', 5.00, 17, 7),
(14, '2026-02-09', 'Ativo', 5.00, 18, 7),
(15, '2026-02-10', 'Ativo', 4.50, 19, 8),
(16, '2026-02-10', 'Ativo', 4.50, 20, 8),
(17, '2026-02-11', 'Ativo', 5.50, 21, 9),
(18, '2026-02-11', 'Pendente', 5.50, 22, 9),
(19, '2026-02-12', 'Ativo', 6.00, 24, 10),
(20, '2026-02-12', 'Ativo', 6.00, 25, 10),
(21, '2026-02-13', 'Ativo', 6.25, 26, 11),
(22, '2026-02-13', 'Ativo', 6.25, 27, 11),
(23, '2026-02-14', 'Ativo', 7.50, 28, 12),
(24, '2026-02-14', 'Ativo', 7.50, 29, 12),
(25, '2026-02-15', 'Ativo', 5.75, 31, 13),
(26, '2026-02-15', 'Ativo', 5.75, 32, 13),
(27, '2026-02-16', 'Ativo', 6.00, 33, 14),
(28, '2026-02-16', 'Ativo', 6.00, 34, 14),
(29, '2026-02-17', 'Ativo', 6.50, 35, 15),
(30, '2026-02-17', 'Ativo', 6.50, 36, 15);

-- Atualiza contrato_coletivo com a referência ao contrato_individual principal de cada rota
UPDATE contrato_coletivo SET id_contrato_individual = 1 WHERE id_contrato = 1;
UPDATE contrato_coletivo SET id_contrato_individual = 3 WHERE id_contrato = 2;
UPDATE contrato_coletivo SET id_contrato_individual = 5 WHERE id_contrato = 3;
UPDATE contrato_coletivo SET id_contrato_individual = 7 WHERE id_contrato = 4;
UPDATE contrato_coletivo SET id_contrato_individual = 9 WHERE id_contrato = 5;
UPDATE contrato_coletivo SET id_contrato_individual = 11 WHERE id_contrato = 6;
UPDATE contrato_coletivo SET id_contrato_individual = 13 WHERE id_contrato = 7;
UPDATE contrato_coletivo SET id_contrato_individual = 15 WHERE id_contrato = 8;
UPDATE contrato_coletivo SET id_contrato_individual = 17 WHERE id_contrato = 9;
UPDATE contrato_coletivo SET id_contrato_individual = 19 WHERE id_contrato = 10;
UPDATE contrato_coletivo SET id_contrato_individual = 21 WHERE id_contrato = 11;
UPDATE contrato_coletivo SET id_contrato_individual = 23 WHERE id_contrato = 12;
UPDATE contrato_coletivo SET id_contrato_individual = 25 WHERE id_contrato = 13;
UPDATE contrato_coletivo SET id_contrato_individual = 27 WHERE id_contrato = 14;
UPDATE contrato_coletivo SET id_contrato_individual = 29 WHERE id_contrato = 15;

-- 9. Carga da tabela carona (30 caronas: 20 realizadas e 10 agendadas)
INSERT INTO carona (id_carona, data, realizado, total_percorrido, id_contrato) VALUES
(1, '2026-06-08', TRUE, 11.40, 1),
(2, '2026-06-09', TRUE, 11.50, 1),
(3, '2026-06-10', TRUE, 10.80, 2),
(4, '2026-06-11', TRUE, 10.90, 2),
(5, '2026-06-09', TRUE, 12.20, 3),
(6, '2026-06-10', TRUE, 12.10, 3),
(7, '2026-06-08', TRUE, 9.80, 4),
(8, '2026-06-11', TRUE, 9.95, 4),
(9, '2026-06-09', TRUE, 13.40, 5),
(10, '2026-06-10', TRUE, 13.30, 5),
(11, '2026-06-08', TRUE, 8.70, 6),
(12, '2026-06-09', TRUE, 7.20, 7),
(13, '2026-06-10', TRUE, 6.50, 8),
(14, '2026-06-11', TRUE, 9.10, 9),
(15, '2026-06-08', TRUE, 6.80, 10),
(16, '2026-06-09', TRUE, 8.30, 11),
(17, '2026-06-10', TRUE, 16.40, 12),
(18, '2026-06-11', TRUE, 10.20, 13),
(19, '2026-06-10', TRUE, 11.10, 14),
(20, '2026-06-11', TRUE, 14.60, 15),
(21, '2026-06-12', FALSE, 11.40, 1),
(22, '2026-06-12', FALSE, 10.80, 2),
(23, '2026-06-12', FALSE, 9.80, 4),
(24, '2026-06-12', FALSE, 13.40, 5),
(25, '2026-06-12', FALSE, 7.20, 7),
(26, '2026-06-12', FALSE, 6.80, 10),
(27, '2026-06-15', FALSE, 16.40, 12),
(28, '2026-06-15', FALSE, 10.20, 13),
(29, '2026-06-15', FALSE, 11.10, 14),
(30, '2026-06-15', FALSE, 14.60, 15);

