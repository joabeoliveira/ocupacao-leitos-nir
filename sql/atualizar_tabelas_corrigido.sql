-- Script SQL CORRIGIDO para atualizar as tabelas no Supabase com as colunas corretas
-- Este script deve ser executado no SQL Editor do Supabase

-- 1. Atualizar tabela leitos
ALTER TABLE leitos 
ADD COLUMN IF NOT EXISTS num_enf VARCHAR(10),
ADD COLUMN IF NOT EXISTS leito VARCHAR(10),
ADD COLUMN IF NOT EXISTS nome_enfermaria VARCHAR(100);

-- 2. Atualizar tabela pacientes (adicionar colunas que podem não existir)
ALTER TABLE pacientes
ADD COLUMN IF NOT EXISTS nome VARCHAR(255),
ADD COLUMN IF NOT EXISTS sexo VARCHAR(10),
ADD COLUMN IF NOT EXISTS data_nascimento DATE,
ADD COLUMN IF NOT EXISTS idade INTEGER,
ADD COLUMN IF NOT EXISTS prontuario VARCHAR(50),
ADD COLUMN IF NOT EXISTS cid10 VARCHAR(10);

-- 3. Atualizar tabela ocupacao_diaria (adicionar colunas que podem não existir)
ALTER TABLE ocupacao_diaria
ADD COLUMN IF NOT EXISTS data_referencia DATE,
ADD COLUMN IF NOT EXISTS leito_id INTEGER,
ADD COLUMN IF NOT EXISTS paciente_id INTEGER,
ADD COLUMN IF NOT EXISTS status VARCHAR(50),
ADD COLUMN IF NOT EXISTS data_entrada TIMESTAMP,
ADD COLUMN IF NOT EXISTS data_saida TIMESTAMP;

-- Adicionar constraints se não existirem
DO $$ 
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM information_schema.table_constraints 
        WHERE constraint_name = 'ocupacao_diaria_leito_id_fkey'
    ) THEN
        ALTER TABLE ocupacao_diaria 
        ADD CONSTRAINT ocupacao_diaria_leito_id_fkey 
        FOREIGN KEY (leito_id) REFERENCES leitos(id);
    END IF;
END $$;

DO $$ 
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM information_schema.table_constraints 
        WHERE constraint_name = 'ocupacao_diaria_paciente_id_fkey'
    ) THEN
        ALTER TABLE ocupacao_diaria 
        ADD CONSTRAINT ocupacao_diaria_paciente_id_fkey 
        FOREIGN KEY (paciente_id) REFERENCES pacientes(id);
    END IF;
END $$;

-- 4. Criar tabela ocupacao_detalhada para armazenar todos os dados da planilha (se não existir)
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

-- 5. Criar índices para melhorar performance (corrigido)
-- Primeiro verificar se os índices já existem
DROP INDEX IF EXISTS idx_leitos_num_enf;
DROP INDEX IF EXISTS idx_pacientes_prontuario;
DROP INDEX IF EXISTS idx_ocupacao_data;
DROP INDEX IF EXISTS idx_ocupacao_detalhada_data;

-- Depois criar os índices
CREATE INDEX idx_leitos_num_enf ON leitos(num_enf);
CREATE INDEX idx_pacientes_prontuario ON pacientes(prontuario);
CREATE INDEX idx_ocupacao_data ON ocupacao_diaria(data_referencia);
CREATE INDEX idx_ocupacao_detalhada_data ON ocupacao_detalhada(data_importacao);