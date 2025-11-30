CREATE DATABASE sistema_agendamento;

USE sistema_agendamento;

CREATE TABLE agendamentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    cpf VARCHAR(14) NOT NULL,
    data_de_nascimento (8) NOT NULL,
    telefone VARCHAR(20),
    data_agendamento DATE NOT NULL,
    hora_agendamento TIME NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Evita dois agendamentos no mesmo horário
ALTER TABLE agendamentos

ADD UNIQUE KEY unico_horario (data_agendamento, hora_agendamento);
