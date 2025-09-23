<?php
require_once 'config/database.php';

$db = new Database();

echo "=== Teste de Atualização das Tabelas ===\n\n";

try {
    // Testar inserção em cada tabela
    echo "Testando inserção nas tabelas...\n\n";
    
    // Testar tabela leitos
    echo "1. Testando tabela 'leitos'...\n";
    $leitoTeste = [
        'num_enf' => '01',
        'leito' => '01',
        'nome_enfermaria' => 'Enfermaria Teste'
    ];
    $db->insert('leitos', [$leitoTeste]);
    echo "   ✅ Inserção em 'leitos' bem-sucedida\n";
    
    // Testar tabela pacientes
    echo "2. Testando tabela 'pacientes'...\n";
    $pacienteTeste = [
        'nome' => 'Paciente Teste',
        'sexo' => 'M',
        'data_nascimento' => '1990-01-01',
        'idade' => 33,
        'prontuario' => '123456',
        'cid10' => 'A00'
    ];
    $db->insert('pacientes', [$pacienteTeste]);
    echo "   ✅ Inserção em 'pacientes' bem-sucedida\n";
    
    // Obter IDs para teste de ocupacao_diaria
    $leitos = $db->select('leitos', 'id', '', '', '1');
    $pacientes = $db->select('pacientes', 'id', '', '', '1');
    
    $leitoId = $leitos[0]['id'];
    $pacienteId = $pacientes[0]['id'];
    
    // Testar tabela ocupacao_diaria
    echo "3. Testando tabela 'ocupacao_diaria'...\n";
    $ocupacaoTeste = [
        'data_referencia' => date('Y-m-d'),
        'leito_id' => $leitoId,
        'paciente_id' => $pacienteId,
        'status' => 'OCUPADO',
        'data_entrada' => date('Y-m-d H:i:s'),
        'data_saida' => null
    ];
    $db->insert('ocupacao_diaria', [$ocupacaoTeste]);
    echo "   ✅ Inserção em 'ocupacao_diaria' bem-sucedida\n";
    
    // Testar tabela ocupacao_detalhada
    echo "4. Testando tabela 'ocupacao_detalhada'...\n";
    $ocupacaoDetalhadaTeste = [
        'num_enf' => '01',
        'leito' => '01',
        'nome_enfermaria' => 'Enfermaria Teste',
        'status' => 'OCUPADO',
        'nome_paciente' => 'Paciente Teste',
        'sexo' => 'M',
        'data_nasc' => '1990-01-01',
        'idade' => 33,
        'data_intern_leito' => date('Y-m-d H:i:s'),
        'prontuario' => '123456',
        'cid10' => 'A00',
        'codigo_ser' => 'SER123',
        'perfil' => 'Perfil Teste',
        'bomba_infusora' => 'Sim',
        'suporte_cirurgico' => 'Não',
        'suporte_alimentar' => 'Sim',
        'modo_ventilatorio' => 'Modo Teste',
        'observacao' => 'Observação de teste',
        'cronico' => true,
        'longa_permanencia' => false,
        'situacao_motivo_permanencia' => 'Motivo teste',
        'gestante' => false,
        'inducao_ao_parto' => false,
        'arbovirose' => false,
        'viabilidade_dialise_peritoneal' => true,
        'infeccao_ativa_antibiotico' => false,
        'historico_cirurgias_intra_abdominais' => false,
        'doenca_neoplasica_avancada' => false,
        'hernia_inguinal_reparar' => false,
        'condicoes_alta_dialise' => true,
        'inserido_no_trs' => false,
        'suspeita_covid' => false,
        'pos_covid' => false,
        'motivo_impedimento' => '',
        'data_impedimento' => null,
        'data_sol_reserva' => null,
        'previsao_intern_reserva' => null,
        'acompanhamento_data_hora' => null
    ];
    $db->insert('ocupacao_detalhada', [$ocupacaoDetalhadaTeste]);
    echo "   ✅ Inserção em 'ocupacao_detalhada' bem-sucedida\n";
    
    // Limpar dados de teste
    echo "\n🗑️  Limpando dados de teste...\n";
    $db->delete('ocupacao_detalhada', 'id=gt.0');
    $db->delete('ocupacao_diaria', 'id=gt.0');
    $db->delete('pacientes', 'id=gt.0');
    $db->delete('leitos', 'id=gt.0');
    
    echo "\n🎉 Todos os testes foram bem-sucedidos!\n";
    echo "✅ As tabelas estão configuradas corretamente.\n";
    
} catch (Exception $e) {
    echo "❌ Erro no teste: " . $e->getMessage() . "\n";
    exit(1);
}
?>