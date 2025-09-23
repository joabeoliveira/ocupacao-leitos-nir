# Automação de Importação de Dados do SMSRio

## Interface de Importação no Sistema

Foi criada uma interface no frontend do sistema administrativo para permitir que os usuários façam upload do arquivo XLS do SMSRio e importem os dados diretamente pelo sistema, sem necessidade de acesso ao servidor ou linha de comando.

### Acesso à Interface

1. Faça login na área administrativa do sistema
2. No menu lateral, clique em "Importar Dados"
3. Ou clique no botão "Importar Dados" na seção de "Ações Rápidas" do dashboard

### Funcionalidades da Interface

- Upload de arquivos XLS/XLSX (tamanho máximo 5MB)
- Validação de tipo e tamanho de arquivo
- Confirmação de importação para evitar acidentes
- Feedback visual durante o processo de importação
- Mensagens de sucesso ou erro detalhadas
- Registro de logs de atividade

## Script de Importação

O script `scripts/importar_leitos_xls.php` foi criado para importar automaticamente os dados do arquivo `RelacaoLeitos.xls` exportado diariamente do SMSRio para o banco de dados Supabase.

### Funcionalidades do Script

1. **Leitura do arquivo XLS**: Utiliza a biblioteca PhpSpreadsheet para ler o arquivo `RelacaoLeitos.xls`
2. **Processamento dos dados**: Converte os dados do arquivo em registros compatíveis com a estrutura da tabela `leitos` no Supabase
3. **Limpeza de dados existentes**: Remove os dados anteriores da tabela `leitos` e `ocupacao_diaria`
4. **Importação dos novos dados**: Insere os novos registros de leitos no banco de dados
5. **Feedback visual**: Exibe informações sobre o processo de importação

### Estrutura esperada do arquivo XLS

O script espera que o arquivo XLS tenha a seguinte estrutura:

| NUM ENF | LEITO | NOME ENFERMARIA         |
|---------|-------|-------------------------|
| 111     | 1     | CLINICA REFERENCIADA    |
| 111     | 2     | CLINICA REFERENCIADA    |

## Como executar a importação manualmente

Para executar a importação manualmente, utilize o seguinte comando no terminal:

```bash
php scripts/importar_leitos_xls.php RelacaoLeitos.xls
```

## Automação no Windows (Agendador de Tarefas)

Para automatizar a importação diária no Windows, siga os passos abaixo:

### 1. Criar um script batch

Crie um arquivo chamado `importar_leitos.bat` na raiz do projeto com o seguinte conteúdo:

```batch
@echo off
cd /d "E:\apps\ocupacao-leitos-nir"
php scripts/importar_leitos_xls.php RelacaoLeitos.xls
```

### 2. Configurar o Agendador de Tarefas

1. Abra o Agendador de Tarefas (Task Scheduler)
2. Clique em "Criar Tarefa Básica"
3. Dê um nome à tarefa, por exemplo: "Importar Leitos SMSRio"
4. Escolha o gatilho "Diário"
5. Defina a hora desejada para a execução (ex: 06:00)
6. Escolha "Iniciar um programa" como ação
7. Navegue até o arquivo `importar_leitos.bat` criado anteriormente
8. Conclua o assistente

### 3. Configurações adicionais (opcional)

Você pode configurar a tarefa para:
- Executar mesmo quando o usuário não estiver logado
- Executar com privilégios mais altos
- Reiniciar a tarefa caso ela falhe

## Verificação da importação

Para verificar se a importação foi bem-sucedida, execute:

```bash
php test_supabase.php
```

Este script mostrará o total de leitos importados e alguns exemplos dos registros.

## Tratamento de erros

O script foi desenvolvido para lidar com os seguintes cenários:

- Arquivo não encontrado
- Erros de leitura do arquivo XLS
- Problemas de conexão com o Supabase
- Erros durante a inserção de dados

Em caso de erro, o script exibirá uma mensagem descritiva para facilitar a identificação do problema.