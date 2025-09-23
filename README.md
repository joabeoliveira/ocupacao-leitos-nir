# Projeto: Ocupação de Leitos NIR

## Instruções Gerais do Chat

Este documento contém todas as instruções e diretrizes que serão seguidas durante o desenvolvimento do projeto **ocupacao-leitos-nir**.

## Regras de Desenvolvimento

### 1. Autorização para Mudanças
- **IMPORTANTE**: Qualquer alteração no código deve ser previamente autorizada pelo usuário
- Nunca modificar código sem permissão explícita
- Sempre solicitar aprovação antes de implementar mudanças

### 2. Ambiente de Desenvolvimento
- Preferência por configuração de ambiente local no desktop
- Foco em visualização de ajustes em tempo real no dashboard
- Desenvolvimento local para melhor experiência de desenvolvimento

### 3. Comunicação
- Todas as respostas em Português
- Ser conciso, direto e objetivo
- Explicar claramente cada passo antes da execução

## Fluxo de Trabalho

### Antes de Qualquer Implementação:
1. Análise dos requisitos
2. Solicitar permissão explícita para mudanças
3. Apresentar plano detalhado de implementação
4. Aguardar aprovação do usuário
5. Executar apenas após confirmação

### Durante o Desenvolvimento:
1. Usar ferramentas adequadas para cada tarefa
2. Executar operações em paralelo quando possível
3. Implementar mudanças de forma incremental
4. Testar cada implementação
5. Documentar todas as alterações

### Após Implementação:
1. Verificar funcionamento
2. Executar testes quando necessário
3. Confirmar que tudo está funcionando corretamente
4. Documentar o que foi implementado

## Dados do Projeto

### Base de Dados Supabase
- **URL**: https://thxgefoywjeaopdsqnfe.supabase.co
- **Chave Anon Public**: eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6InRoeGdlZm95d2plYW9wZHNxbmZlIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NTgxMTc2NzYsImV4cCI6MjA3MzY5MzY3Nn0.gIr5Cem1_HujYH9TzDCfBy6SjlbblQAgC3G9ZiVsctM

### Tabelas do Banco
1. **leitos** - Informações dos leitos
2. **pacientes** - Dados dos pacientes
3. **ocupacao_diaria** - Registros diários de ocupação

### Fonte dos Dados
- Portal Municipal SMSRio
- Exportação em planilha (dados-diario-SMSRio.xlsx)
- Formato CSV para indicadores e taxas de ocupação

## Indicadores e Métricas

### Taxas de Ocupação
- Taxa de ocupação geral
- Taxa de ocupação geral ajustada
- Taxa de ocupação operacional
- Taxa de ocupação operacional ajustada

### Indicadores Principais
- Quantitativo leitos emergência
- Capacidade instalada
- Capacidade instalada ajustada
- Capacidade operacional
- Capacidade operacional ajustada
- Pacientes-Dia
- Porcentagem de Leitos Impedidos

## Filtros Disponíveis

### Filtros de Período
- **Hoje** - Dados do dia atual
- **Última Semana** - 7 dias
- **Último Mês** - 30 dias
- **Último Trimestre** - 90 dias
- **Personalizado** - Data de início e fim definidas pelo usuário

### Filtros por Especialidade/Clínica
- Todas as especialidades
- **CIR. VASCULAR** - Cirurgia Vascular
- **CIRURGIA CABEÇA E PESCOÇO** - Cirurgia Especializada
- **CIRURGIA GERAL** - Cirurgia Geral
- **CIRURGIA PEDIATRICA** - Cirurgia Pediátrica
- **CIRURGICA REFERENCIADA** - Cirurgia Referenciada
- **CIRURGICA REFERENCIADA - FEMININA** - Cirurgia Feminina
- **CIRURGICA REFERENCIADA - MASCULINA** - Cirurgia Masculina
- **CLINICA - CARDIOLOGIA** - Clínica Cardiológica
- **CLINICA - NEFROLOGIA** - Clínica Nefrológica
- **CLINICA MEDICA** - Clínica Médica Geral
- **CLINICA REFERENCIADA** - Clínica Referenciada
- **CLINICA REFERENCIADA - PED** - Clínica Pediátrica
- **GINECOLOGIA** - Ginecologia
- **HOSPITAL DIA** - Atendimento Ambulatorial
- **NEUROCIRURGIA** - Cirurgia Neurológica
- **OBSTETRICIA** - Obstetrícia e Maternidade
- **ORTOPEDIA** - Ortopedia e Traumatologia
- **PEDIATRIA** - Pediatria Geral
- **TRANSPLANTE** - Unidade de Transplantes
- **UI NEONATAL** - Unidade Intensiva Neonatal
- **UNIDADE CORONARIANA** - Unidade Coronariana
- **UROLOGIA** - Urologia
- **UTI ADULTO** - UTI para Adultos
- **UTI ADULTO II** - UTI Adulto Secundária
- **UTI NEONATAL** - UTI Neonatal
- **UTI PEDIATRICO** - UTI Pediátrica

### Filtros por Status
- Todos os status
- Ocupados
- Livres
- Impedidos
- Manutenção
- Isolamento
- Desinfecção

## Tecnologias e Ferramentas

### Stack Principal
- **Backend**: PHP
- **Frontend**: JavaScript, CSS
- **Gráficos**: Biblioteca otimizada para visualização de dados
- **Banco de Dados**: Supabase (PostgreSQL)

### Ambiente de Deploy
- **Servidor**: VPS com EasyPanel
- **Acesso**: Dashboard público com filtros

## Perfis de Usuário

### Administradores
- **Quantidade**: 2 usuários
- **Permissões**: Acesso completo ao sistema

### Usuários Padrão
- **Quantidade**: 5 usuários
- **Permissões**: Acesso limitado conforme perfil

### Dashboard Público
- **Acesso**: Público
- **Funcionalidades**: Visualização com filtros

## Estrutura do Projeto

```
ocupacao-leitos-nir/
├── README.md                    # Documentação principal
├── index.php                    # Dashboard público
├── config/
│   └── database.php            # Configuração Supabase
├── includes/
│   └── functions.php           # Funções utilitárias
├── assets/
│   ├── css/
│   │   ├── dashboard.css       # Estilos do dashboard
│   │   └── admin.css           # Estilos da área admin
│   └── js/
│       ├── dashboard.js        # JavaScript do dashboard
│       └── admin.js           # JavaScript da área admin
├── api/
│   └── dashboard.php           # API para dados do dashboard
├── admin/
│   ├── index.php              # Dashboard administrativo
│   ├── login.php              # Página de login
│   ├── logout.php             # Script de logout
│   ├── leitos.php             # Gestão de leitos
│   ├── pacientes.php          # Gestão de pacientes
│   ├── ocupacao.php           # Gestão de ocupação
│   ├── relatorios.php         # Relatórios
│   ├── usuarios.php           # Gestão de usuários
│   ├── configuracoes.php      # Configurações do sistema
│   ├── import.php             # Interface de importação de dados
│   └── process_import.php     # Processamento da importação
├── scripts/
│   └── importar_leitos_xls.php # Script de importação de dados
└── docs/
    ├── database_schema.md      # Estrutura do banco de dados
    └── deploy_easypanel.md     # Guia de deploy
```

## Características Técnicas

### Frontend
- **HTML5/CSS3** responsivo
- **Bootstrap 5** para layout e componentes
- **Chart.js** para gráficos interativos
- **JavaScript ES6+** modular
- **Font Awesome** para ícones

### Backend
- **PHP 8.1+** orientado a objetos
- **Arquitetura MVC** simplificada
- **Supabase** como banco de dados
- **API RESTful** para comunicação
- **JWT + Sessions** para autenticação

### Funcionalidades Implementadas
- ✅ Dashboard público com filtros avançados
- ✅ Filtro personalizado por data
- ✅ **26 especialidades médicas** exatas da lista SMSRio
- ✅ **6 status de leitos** hospitalares completos
- ✅ **423 leitos** distribuídos conforme padrão SMSRio
- ✅ Área administrativa com autenticação
- ✅ Sistema de gráficos interativos
- ✅ API para dados em tempo real
- ✅ Layout responsivo
- ✅ Script para popular dados reais
- ✅ Configuração para deploy no EasyPanel
- ✅ Automação de importação de dados do SMSRio
- ✅ Interface web para importação de dados

### Próximas Implementações
- [ ] CRUD completo de leitos
- [ ] CRUD completo de pacientes
- [ ] Sistema de relatórios
- [ ] Importação de dados SMSRio
- [ ] Notificações e alertas
- [ ] Sistema de backup

## Como Usar Este Documento

Este documento será atualizado conforme o projeto evolui, mantendo um registro completo de:
- Todas as decisões tomadas
- Implementações realizadas
- Configurações aplicadas
- Problemas encontrados e soluções
- Próximos passos planejados

## Como Executar o Projeto

### 1. Ambiente Local de Desenvolvimento
```bash
# Clone ou baixe o projeto
cd ocupacao-leitos-nir

# Inicie um servidor PHP local
php -S localhost:8000

# Acesse o dashboard público
http://localhost:8000

# Acesse a área administrativa
http://localhost:8000/admin
```

### 2. População de Dados
```bash
# Acessar a página de população
http://localhost:8000/popular_dados.php

# Ou executar via linha de comando
php scripts/popular_dados.php
```

### 3. Importação de Dados do SMSRio

#### Via Interface Web (recomendado):
1. Faça login na área administrativa
2. Acesse "Importar Dados" no menu lateral
3. Selecione o arquivo XLS do SMSRio
4. Confirme e clique em "Importar Dados"

#### Via Linha de Comando:
```bash
php scripts/importar_leitos_xls.php RelacaoLeitos.xls
```

Para configurar a importação automática diária, consulte o arquivo [`docs/automacao_importacao.md`](docs/automacao_importacao.md).

### 4. Credenciais de Teste
**Administrador:**
- Email: `admin@smsrio.rj.gov.br`
- Senha: `admin123`

**Gestor:**
- Email: `gestor@smsrio.rj.gov.br`
- Senha: `gestor123`

### 5. Deploy em Produção
Consulte o arquivo [`docs/deploy_easypanel.md`](docs/deploy_easypanel.md) para instruções completas de deploy no EasyPanel.

## Banco de Dados

O sistema utiliza Supabase (PostgreSQL) como banco de dados. A estrutura completa das tabelas está documentada em [`docs/database_schema.md`](docs/database_schema.md).

### Tabelas Principais:
- **leitos** - Informações dos leitos hospitalares (423 leitos em 26 especialidades SMSRio)
- **pacientes** - Dados dos pacientes
- **ocupacao_diaria** - Registros diários de ocupação
- **usuarios** - Sistema de autenticação
- **indicadores_calculados** - Cache de indicadores
- **logs_atividade** - Auditoria do sistema

---

**Data de Criação**: 2025-09-23
**Última Atualização**: 2025-09-23
**Status**: Em desenvolvimento ⚒️