# Atualização do Supabase

## Problema Identificado

Ao executar os scripts SQL, ocorreu um erro na criação de índices:

```
ERRO: 42703: coluna "prontuario" não existe
```

Este erro ocorre porque os índices estavam sendo criados antes das tabelas serem atualizadas com a nova estrutura.

## Solução Implementada

1. Criamos um novo script SQL corrigido: `sql/atualizar_tabelas_corrigido.sql`
2. O script agora segue a ordem correta:
   - Primeiro cria/atualiza as tabelas
   - Depois cria os índices
3. Adicionamos verificações para evitar duplicação de índices

## Como Executar a Atualização

1. Acesse o painel do Supabase
2. Vá para o SQL Editor
3. Execute o script `sql/atualizar_tabelas_corrigido.sql`
4. Após a execução, execute `REFRESH SCHEMA`
5. Execute o script `testar_atualizacao_tabelas.php` para verificar

## Estrutura das Tabelas

### Tabela `leitos`
- id (SERIAL PRIMARY KEY)
- num_enf (VARCHAR(10))
- leito (VARCHAR(10))
- nome_enfermaria (VARCHAR(100))

### Tabela `pacientes`
- id (SERIAL PRIMARY KEY)
- nome (VARCHAR(255))
- sexo (VARCHAR(10))
- data_nascimento (DATE)
- idade (INTEGER)
- prontuario (VARCHAR(50))
- cid10 (VARCHAR(10))

### Tabela `ocupacao_diaria`
- id (SERIAL PRIMARY KEY)
- data_referencia (DATE)
- leito_id (INTEGER REFERENCES leitos(id))
- paciente_id (INTEGER REFERENCES pacientes(id))
- status (VARCHAR(50))
- data_entrada (TIMESTAMP)
- data_saida (TIMESTAMP)

### Tabela `ocupacao_detalhada`
- id (SERIAL PRIMARY KEY)
- data_importacao (TIMESTAMP DEFAULT NOW())
- num_enf (VARCHAR(10))
- leito (VARCHAR(10))
- nome_enfermaria (VARCHAR(100))
- status (VARCHAR(50))
- nome_paciente (VARCHAR(255))
- sexo (VARCHAR(10))
- data_nasc (DATE)
- idade (INTEGER)
- data_intern_leito (TIMESTAMP)
- prontuario (VARCHAR(50))
- cid10 (VARCHAR(10))
- codigo_ser (VARCHAR(50))
- perfil (VARCHAR(100))
- bomba_infusora (VARCHAR(50))
- suporte_cirurgico (VARCHAR(50))
- suporte_alimentar (VARCHAR(50))
- modo_ventilatorio (VARCHAR(100))
- observacao (TEXT)
- cronico (BOOLEAN)
- longa_permanencia (BOOLEAN)
- situacao_motivo_permanencia (TEXT)
- gestante (BOOLEAN)
- inducao_ao_parto (BOOLEAN)
- arbovirose (BOOLEAN)
- viabilidade_dialise_peritoneal (BOOLEAN)
- infeccao_ativa_antibiotico (BOOLEAN)
- historico_cirurgias_intra_abdominais (BOOLEAN)
- doenca_neoplasica_avancada (BOOLEAN)
- hernia_inguinal_reparar (BOOLEAN)
- condicoes_alta_dialise (BOOLEAN)
- inserido_no_trs (BOOLEAN)
- suspeita_covid (BOOLEAN)
- pos_covid (BOOLEAN)
- motivo_impedimento (TEXT)
- data_impedimento (DATE)
- data_sol_reserva (DATE)
- previsao_intern_reserva (DATE)
- acompanhamento_data_hora (TIMESTAMP)

## Índices Criados

- idx_leitos_num_enf ON leitos(num_enf)
- idx_pacientes_prontuario ON pacientes(prontuario)
- idx_ocupacao_data ON ocupacao_diaria(data_referencia)
- idx_ocupacao_detalhada_data ON ocupacao_detalhada(data_importacao)