-- Script SQL para atualizar as tabelas no Supabase com as colunas corretas
-- Este script deve ser executado no SQL Editor do Supabase

-- 1. Atualizar tabela leitos
ALTER TABLE leitos 
ADD COLUMN IF NOT EXISTS num_enf VARCHAR(10),
ADD COLUMN IF NOT EXISTS leito VARCHAR(10),
ADD COLUMN IF NOT EXISTS nome_enfermaria VARCHAR(100);

-- 2. Criar tabela pacientes (se não existir) com todas as colunas necessárias
CREATE TABLE IF NOT EXISTS pacientes (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(255),
    sexo VARCHAR(10),
    data_nascimento DATE,
    idade INTEGER,
    prontuario VARCHAR(50),
    cid10 VARCHAR(10)
);

-- 3. Criar tabela ocupacao_diaria (se não existir) com todas as colunas necessárias
CREATE TABLE IF NOT EXISTS ocupacao_diaria (
    id SERIAL PRIMARY KEY,
    data_referencia DATE,
    leito_id INTEGER REFERENCES leitos(id),
    paciente_id INTEGER REFERENCES pacientes(id),
    status VARCHAR(50),
    data_entrada TIMESTAMP,
    data_saida TIMESTAMP
);

-- 4. Criar tabela ocupacao_detalhada para armazenar todos os dados da planilha
CREATE TABLE IF NOT EXISTS ocupacao_detalhada (
    id SERIAL PRIMARY KEY,
    data_importacao TIMESTAMP DEFAULT NOW(),
    
    -- Dados do leito
    num_enf VARCHAR(10),
    leito VARCHAR(10),
    nome_enfermaria VARCHAR(100),
    status VARCHAR(50),
    
    -- Dados do paciente
    nome_paciente VARCHAR(255),
    sexo VARCHAR(10),
    data_nasc DATE,
    idade INTEGER,
    data_intern_leito TIMESTAMP,
    prontuario VARCHAR(50),
    cid10 VARCHAR(10),
    
    -- Outras informações da planilha
    codigo_ser VARCHAR(50),
    perfil VARCHAR(100),
    bomba_infusora VARCHAR(50),
    suporte_cirurgico VARCHAR(50),
    suporte_alimentar VARCHAR(50),
    modo_ventilatorio VARCHAR(100),
    observacao TEXT,
    cronico BOOLEAN,
    longa_permanencia BOOLEAN,
    situacao_motivo_permanencia TEXT,
    gestante BOOLEAN,
    inducao_ao_parto BOOLEAN,
    arbovirose BOOLEAN,
    viabilidade_dialise_peritoneal BOOLEAN,
    infeccao_ativa_antibiotico BOOLEAN,
    historico_cirurgias_intra_abdominais BOOLEAN,
    doenca_neoplasica_avancada BOOLEAN,
    hernia_inguinal_reparar BOOLEAN,
    condicoes_alta_dialise BOOLEAN,
    inserido_no_trs BOOLEAN,
    suspeita_covid BOOLEAN,
    pos_covid BOOLEAN,
    motivo_impedimento TEXT,
    data_impedimento DATE,
    data_sol_reserva DATE,
    previsao_intern_reserva DATE,
    acompanhamento_data_hora TIMESTAMP
);

-- 5. Criar índices para melhorar performance
CREATE INDEX IF NOT EXISTS idx_leitos_num_enf ON leitos(num_enf);
CREATE INDEX IF NOT EXISTS idx_pacientes_prontuario ON pacientes(prontuario);
CREATE INDEX IF NOT EXISTS idx_ocupacao_data ON ocupacao_diaria(data_referencia);
CREATE INDEX IF NOT EXISTS idx_ocupacao_detalhada_data ON ocupacao_detalhada(data_importacao);