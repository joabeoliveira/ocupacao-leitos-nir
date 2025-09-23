-- Script SQL para corrigir e atualizar as tabelas no Supabase
-- Este script deve ser executado no SQL Editor do Supabase

-- 1. Verificar se a tabela leitos existe, senão criar
CREATE TABLE IF NOT EXISTS leitos (
    id SERIAL PRIMARY KEY,
    num_enf VARCHAR(10),
    leito VARCHAR(10),
    nome_enfermaria VARCHAR(100)
);

-- 2. Verificar se a tabela pacientes existe, senão criar
CREATE TABLE IF NOT EXISTS pacientes (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(255),
    sexo VARCHAR(10),
    data_nascimento DATE,
    idade INTEGER,
    prontuario VARCHAR(50),
    cid10 VARCHAR(10)
);

-- 3. Verificar se a tabela ocupacao_diaria existe, senão criar
CREATE TABLE IF NOT EXISTS ocupacao_diaria (
    id SERIAL PRIMARY KEY,
    data_referencia DATE,
    leito_id INTEGER,
    paciente_id INTEGER,
    status VARCHAR(50),
    data_entrada TIMESTAMP,
    data_saida TIMESTAMP
);

-- 4. Verificar se a tabela ocupacao_detalhada existe, senão criar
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

-- 5. Adicionar constraints e relacionamentos se não existirem
-- Primeiro remover constraints existentes (se houver)
ALTER TABLE ocupacao_diaria DROP CONSTRAINT IF EXISTS ocupacao_diaria_leito_id_fkey;
ALTER TABLE ocupacao_diaria DROP CONSTRAINT IF EXISTS ocupacao_diaria_paciente_id_fkey;

-- Adicionar constraints
ALTER TABLE ocupacao_diaria 
ADD CONSTRAINT ocupacao_diaria_leito_id_fkey 
FOREIGN KEY (leito_id) REFERENCES leitos(id);

ALTER TABLE ocupacao_diaria 
ADD CONSTRAINT ocupacao_diaria_paciente_id_fkey 
FOREIGN KEY (paciente_id) REFERENCES pacientes(id);

-- 6. Criar índices para melhorar performance
-- Verificar se os índices já existem antes de criá-los
DO $$ 
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM pg_class c 
        JOIN pg_namespace n ON n.oid = c.relnamespace 
        WHERE c.relname = 'idx_leitos_num_enf' AND n.nspname = 'public'
    ) THEN
        CREATE INDEX idx_leitos_num_enf ON leitos(num_enf);
    END IF;
END $$;

DO $$ 
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM pg_class c 
        JOIN pg_namespace n ON n.oid = c.relnamespace 
        WHERE c.relname = 'idx_pacientes_prontuario' AND n.nspname = 'public'
    ) THEN
        CREATE INDEX idx_pacientes_prontuario ON pacientes(prontuario);
    END IF;
END $$;

DO $$ 
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM pg_class c 
        JOIN pg_namespace n ON n.oid = c.relnamespace 
        WHERE c.relname = 'idx_ocupacao_data' AND n.nspname = 'public'
    ) THEN
        CREATE INDEX idx_ocupacao_data ON ocupacao_diaria(data_referencia);
    END IF;
END $$;

DO $$ 
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM pg_class c 
        JOIN pg_namespace n ON n.oid = c.relnamespace 
        WHERE c.relname = 'idx_ocupacao_detalhada_data' AND n.nspname = 'public'
    ) THEN
        CREATE INDEX idx_ocupacao_detalhada_data ON ocupacao_detalhada(data_importacao);
    END IF;
END $$;