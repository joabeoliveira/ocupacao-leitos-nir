<?php
require_once '../includes/functions.php';
require_once '../config/database.php';

// Verificar se usuário está logado
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Verificar se é admin (usando uma verificação simples por enquanto)
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

$pageTitle = 'Importar Dados';
include '../includes/header_admin.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar_admin.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Importar Dados do SMSRio</h1>
            </div>
            
            <div class="alert alert-info" role="alert">
                <h4 class="alert-heading">Instruções</h4>
                <p>Para importar os dados do sistema SMSRio:</p>
                <ol>
                    <li>Faça o download do arquivo "RelacaoLeitos.xls" do sistema SMSRio</li>
                    <li>Selecione o arquivo abaixo</li>
                    <li>Clique em "Importar Dados"</li>
                </ol>
                <p class="mb-0">O processo irá atualizar todos os dados do sistema com as informações mais recentes do SMSRio.</p>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <form id="importForm" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="arquivoXls" class="form-label">Arquivo XLS do SMSRio</label>
                            <input class="form-control" type="file" id="arquivoXls" name="arquivo" accept=".xls,.xlsx" required>
                            <div class="form-text">Selecione o arquivo "RelacaoLeitos.xls" exportado do sistema SMSRio</div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary" id="importBtn">
                            <span class="spinner-border spinner-border-sm d-none" id="spinner" role="status" aria-hidden="true"></span>
                            <span id="btnText">Importar Dados</span>
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="card mt-4 d-none" id="resultCard">
                <div class="card-header">
                    <h5 class="card-title mb-0">Resultado da Importação</h5>
                </div>
                <div class="card-body">
                    <div id="resultMessage"></div>
                </div>
            </div>
            
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Informações sobre a Importação</h5>
                </div>
                <div class="card-body">
                    <h6>O que é importado:</h6>
                    <ul>
                        <li>Dados completos de leitos (número, enfermaria, status)</li>
                        <li>Informações detalhadas de pacientes (nome, prontuário, CID-10, etc.)</li>
                        <li>Registros de ocupação diária</li>
                        <li>Todos os campos adicionais da planilha (suporte ventilatório, condições especiais, etc.)</li>
                    </ul>
                    
                    <h6>Processo de Importação:</h6>
                    <ol>
                        <li>Os dados existentes são removidos</li>
                        <li>Os novos dados são importados do arquivo XLS</li>
                        <li>As tabelas são atualizadas com informações completas</li>
                    </ol>
                    
                    <div class="alert alert-warning" role="alert">
                        <strong>Atenção:</strong> Esta operação substitui todos os dados existentes no sistema. 
                        Certifique-se de que está importando o arquivo correto.
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
document.getElementById('importForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const importBtn = document.getElementById('importBtn');
    const spinner = document.getElementById('spinner');
    const btnText = document.getElementById('btnText');
    const resultCard = document.getElementById('resultCard');
    const resultMessage = document.getElementById('resultMessage');
    
    // Mostrar spinner e desabilitar botão
    spinner.classList.remove('d-none');
    btnText.textContent = 'Importando...';
    importBtn.disabled = true;
    
    fetch('process_import.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        // Esconder spinner e habilitar botão
        spinner.classList.add('d-none');
        btnText.textContent = 'Importar Dados';
        importBtn.disabled = false;
        
        // Mostrar resultado
        resultCard.classList.remove('d-none');
        
        if (data.success) {
            resultMessage.innerHTML = `
                <div class="alert alert-success" role="alert">
                    <h4 class="alert-heading">Sucesso!</h4>
                    <p>${data.message.replace(/\n/g, '<br>')}</p>
                </div>
            `;
        } else {
            resultMessage.innerHTML = `
                <div class="alert alert-danger" role="alert">
                    <h4 class="alert-heading">Erro!</h4>
                    <p>${data.message.replace(/\n/g, '<br>')}</p>
                </div>
            `;
        }
    })
    .catch(error => {
        // Esconder spinner e habilitar botão
        spinner.classList.add('d-none');
        btnText.textContent = 'Importar Dados';
        importBtn.disabled = false;
        
        // Mostrar erro
        resultCard.classList.remove('d-none');
        resultMessage.innerHTML = `
            <div class="alert alert-danger" role="alert">
                <h4 class="alert-heading">Erro!</h4>
                <p>Ocorreu um erro ao processar a importação: ${error.message}</p>
            </div>
        `;
    });
});
</script>

<?php include '../includes/footer.php'; ?>