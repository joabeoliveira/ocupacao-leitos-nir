# Database Schema - Ocupação de Leitos NIR

## Estrutura das Tabelas no Supabase

### 1. Tabela: leitos
``sql
CREATE TABLE leitos (
    id SERIAL PRIMARY KEY,
    numero VARCHAR(20) NOT NULL UNIQUE,
    ala VARCHAR(100) NOT NULL,
    andar INTEGER,
    especialidade VARCHAR(100) NOT NULL,
    tipo VARCHAR(50) NOT NULL, -- UTI, Enfermaria, Emergência, etc.
    status VARCHAR(20) DEFAULT 'livre', -- livre, ocupado, impedido, manutencao
    observacoes TEXT,
    data_criacao TIMESTAMP DEFAULT NOW(),
    data_atualizacao TIMESTAMP DEFAULT NOW(),
    ativo BOOLEAN DEFAULT true
);
```

### 2. Tabela: pacientes
```sql
CREATE TABLE pacientes (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    cpf VARCHAR(11) UNIQUE,
    data_nascimento DATE,
    sexo CHAR(1) CHECK (sexo IN ('M', 'F')),
    telefone VARCHAR(20),
    endereco TEXT,
    convenio VARCHAR(100),
    numero_convenio VARCHAR(50),
    contato_emergencia VARCHAR(255),
    observacoes_medicas TEXT,
    data_criacao TIMESTAMP DEFAULT NOW(),
    data_atualizacao TIMESTAMP DEFAULT NOW(),
    ativo BOOLEAN DEFAULT true
);
```

### 3. Tabela: ocupacao_diaria
```sql
CREATE TABLE ocupacao_diaria (
    id SERIAL PRIMARY KEY,
    data_referencia DATE NOT NULL,
    leito_id INTEGER REFERENCES leitos(id),
    paciente_id INTEGER REFERENCES pacientes(id),
    data_entrada TIMESTAMP,
    data_saida TIMESTAMP,
    status VARCHAR(20) NOT NULL, -- ocupado, livre, impedido, manutencao
    motivo_impedimento TEXT,
    observacoes TEXT,
    usuario_registro VARCHAR(100),
    data_criacao TIMESTAMP DEFAULT NOW(),
    data_atualizacao TIMESTAMP DEFAULT NOW(),
    
    UNIQUE(data_referencia, leito_id)
);
```

### 4. Tabela: usuarios (Sistema de Autenticação)
```sql
CREATE TABLE usuarios (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    senha_hash VARCHAR(255) NOT NULL,
    papel VARCHAR(20) DEFAULT 'usuario', -- admin, gestor, usuario
    ativo BOOLEAN DEFAULT true,
    ultimo_acesso TIMESTAMP,
    data_criacao TIMESTAMP DEFAULT NOW(),
    data_atualizacao TIMESTAMP DEFAULT NOW()
);
```

### 5. Tabela: indicadores_calculados (Cache de Indicadores)
```sql
CREATE TABLE indicadores_calculados (
    id SERIAL PRIMARY KEY,
    data_referencia DATE NOT NULL,
    especialidade VARCHAR(100),
    total_leitos INTEGER DEFAULT 0,
    leitos_ocupados INTEGER DEFAULT 0,
    leitos_livres INTEGER DEFAULT 0,
    leitos_impedidos INTEGER DEFAULT 0,
    leitos_manutencao INTEGER DEFAULT 0,
    taxa_ocupacao_geral DECIMAL(5,2) DEFAULT 0,
    taxa_ocupacao_operacional DECIMAL(5,2) DEFAULT 0,
    taxa_ocupacao_geral_ajustada DECIMAL(5,2) DEFAULT 0,
    taxa_ocupacao_operacional_ajustada DECIMAL(5,2) DEFAULT 0,
    capacidade_instalada INTEGER DEFAULT 0,
    capacidade_operacional INTEGER DEFAULT 0,
    pacientes_dia INTEGER DEFAULT 0,
    porcentagem_leitos_impedidos DECIMAL(5,2) DEFAULT 0,
    data_calculo TIMESTAMP DEFAULT NOW(),
    
    UNIQUE(data_referencia, especialidade)
);
```

### 6. Tabela: logs_atividade (Auditoria)
```sql
CREATE TABLE logs_atividade (
    id SERIAL PRIMARY KEY,
    usuario_id INTEGER REFERENCES usuarios(id),
    acao VARCHAR(255) NOT NULL,
    tabela_afetada VARCHAR(100),
    registro_id INTEGER,
    detalhes JSONB,
    ip_address INET,
    user_agent TEXT,
    data_hora TIMESTAMP DEFAULT NOW()
);
```

## Índices para Performance
```sql
-- Índices principais
CREATE INDEX idx_leitos_status ON leitos(status);
CREATE INDEX idx_leitos_especialidade ON leitos(especialidade);
CREATE INDEX idx_leitos_ativo ON leitos(ativo);

CREATE INDEX idx_ocupacao_data_referencia ON ocupacao_diaria(data_referencia);
CREATE INDEX idx_ocupacao_leito_id ON ocupacao_diaria(leito_id);
CREATE INDEX idx_ocupacao_paciente_id ON ocupacao_diaria(paciente_id);
CREATE INDEX idx_ocupacao_status ON ocupacao_diaria(status);

CREATE INDEX idx_indicadores_data_especialidade ON indicadores_calculados(data_referencia, especialidade);

CREATE INDEX idx_logs_usuario_data ON logs_atividade(usuario_id, data_hora);
```

## Views Úteis
```
-- View para ocupação atual
CREATE VIEW v_ocupacao_atual AS
SELECT 
    l.id,
    l.numero,
    l.ala,
    l.especialidade,
    l.tipo,
    COALESCE(od.status, l.status) as status_atual,
    p.nome as paciente_nome,
    od.data_entrada,
    od.observacoes
FROM leitos l
LEFT JOIN ocupacao_diaria od ON l.id = od.leito_id 
    AND od.data_referencia = CURRENT_DATE
LEFT JOIN pacientes p ON od.paciente_id = p.id
WHERE l.ativo = true;

-- View para indicadores diários
CREATE VIEW v_indicadores_diarios AS
SELECT 
    data_referencia,
    especialidade,
    COUNT(*) as total_leitos,
    COUNT(CASE WHEN status = 'ocupado' THEN 1 END) as leitos_ocupados,
    COUNT(CASE WHEN status = 'livre' THEN 1 END) as leitos_livres,
    COUNT(CASE WHEN status = 'impedido' THEN 1 END) as leitos_impedidos,
    ROUND(
        (COUNT(CASE WHEN status = 'ocupado' THEN 1 END) * 100.0 / COUNT(*)), 
        2
    ) as taxa_ocupacao
FROM ocupacao_diaria od
JOIN leitos l ON od.leito_id = l.id
GROUP BY data_referencia, especialidade;
```

## Funções Stored Procedures
```sql
-- Função para calcular indicadores diários
CREATE OR REPLACE FUNCTION calcular_indicadores_diarios(data_ref DATE)
RETURNS VOID AS $$
BEGIN
    INSERT INTO indicadores_calculados (
        data_referencia,
        especialidade,
        total_leitos,
        leitos_ocupados,
        taxa_ocupacao_geral
    )
    SELECT 
        data_ref,
        l.especialidade,
        COUNT(*),
        COUNT(CASE WHEN od.status = 'ocupado' THEN 1 END),
        ROUND(
            (COUNT(CASE WHEN od.status = 'ocupado' THEN 1 END) * 100.0 / COUNT(*)), 
            2
        )
    FROM leitos l
    LEFT JOIN ocupacao_diaria od ON l.id = od.leito_id 
        AND od.data_referencia = data_ref
    WHERE l.ativo = true
    GROUP BY l.especialidade
    ON CONFLICT (data_referencia, especialidade) 
    DO UPDATE SET
        total_leitos = EXCLUDED.total_leitos,
        leitos_ocupados = EXCLUDED.leitos_ocupados,
        taxa_ocupacao_geral = EXCLUDED.taxa_ocupacao_geral,
        data_calculo = NOW();
END;
$$ LANGUAGE plpgsql;
```

## Dados Iniciais para Teste
```sql
// Inserir especialidades/tipos de leito
INSERT INTO leitos (numero, ala, andar, especialidade, tipo, status) VALUES
('UTI-A-01', 'UTI ADULTO', 3, 'uti_adulto', 'UTI', 'livre'),
('UTI-A2-01', 'UTI ADULTO II', 3, 'uti_adulto_ii', 'UTI', 'ocupado'),
('UTI-N-01', 'UTI NEONATAL', 4, 'uti_neonatal', 'UTI', 'livre'),
('UTI-P-01', 'UTI PEDIATRICO', 4, 'uti_pediatrico', 'UTI', 'ocupado'),
('UI-N-01', 'UI NEONATAL', 4, 'ui_neonatal', 'UTI', 'livre'),
('UCO-01', 'UNIDADE CORONARIANA', 4, 'unidade_coronariana', 'UTI', 'ocupado'),
('CM-5-01', 'CLINICA MEDICA', 5, 'clinica_medica', 'Enfermaria', 'livre'),
('CCAR-5-01', 'CLINICA - CARDIOLOGIA', 5, 'clinica_cardiologia', 'Enfermaria', 'ocupado'),
('CNEF-5-01', 'CLINICA - NEFROLOGIA', 5, 'clinica_nefrologia', 'Enfermaria', 'livre'),
('CR-6-01', 'CLINICA REFERENCIADA', 6, 'clinica_referenciada', 'Enfermaria', 'ocupado'),
('CRP-6-01', 'CLINICA REFERENCIADA - PED', 6, 'clinica_referenciada_ped', 'Enfermaria', 'livre'),
('CG-8-01', 'CIRURGIA GERAL', 8, 'cirurgia_geral', 'Cirurgia', 'ocupado'),
('CVAS-8-01', 'CIR. VASCULAR', 8, 'cir_vascular', 'Cirurgia', 'livre'),
('CCP-9-01', 'CIRURGIA CABECA E PESCOÇO', 9, 'cirurgia_cabeca_pescoco', 'Cirurgia', 'ocupado'),
('CPED-9-01', 'CIRURGIA PEDIATRICA', 9, 'cirurgia_pediatrica', 'Cirurgia', 'livre'),
('NEU-10-01', 'NEUROCIRURGIA', 10, 'neurocirurgia', 'Cirurgia', 'ocupado'),
('CR-10-01', 'CIRURGICA REFERENCIADA', 10, 'cirurgica_referenciada', 'Cirurgia', 'livre'),
('CRF-10-01', 'CIRURGICA REFERENCIADA - FEMININA', 10, 'cirurgica_referenciada_feminina', 'Cirurgia', 'ocupado'),
('CRM-10-01', 'CIRURGICA REFERENCIADA - MASCULINA', 10, 'cirurgica_referenciada_masculina', 'Cirurgia', 'livre'),
('GO-11-01', 'GINECOLOGIA', 11, 'ginecologia', 'Enfermaria', 'ocupado'),
('OB-11-01', 'OBSTETRICIA', 11, 'obstetricia', 'Enfermaria', 'livre'),
('ORT-12-01', 'ORTOPEDIA', 12, 'ortopedia', 'Enfermaria', 'ocupado'),
('PED-12-01', 'PEDIATRIA', 12, 'pediatria', 'Enfermaria', 'livre'),
('URO-12-01', 'UROLOGIA', 12, 'urologia', 'Enfermaria', 'ocupado'),
('TR-13-01', 'TRANSPLANTE', 13, 'transplante', 'Enfermaria', 'livre'),
('HD-13-01', 'HOSPITAL DIA', 13, 'hospital_dia', 'Hospital Dia', 'ocupado');

// Inserir usuário admin padrão
INSERT INTO usuarios (nome, email, senha_hash, papel) VALUES
('Administrador', 'admin@smsrio.rj.gov.br', 
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // senha: admin123
 'admin');
```
