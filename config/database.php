<?php
// Configuração da conexão com Supabase
class SupabaseConfig {
    const URL = 'https://thxgefoywjeaopdsqnfe.supabase.co';
    const ANON_KEY = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6InRoeGdlZm95d2plYW9wZHNxbmZlIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NTgxMTc2NzYsImV4cCI6MjA3MzY5MzY3Nn0.gIr5Cem1_HujYH9TzDCfBy6SjlbblQAgC3G9ZiVsctM';
    
    public static function getHeaders() {
        return [
            'apikey: ' . self::ANON_KEY,
            'Authorization: Bearer ' . self::ANON_KEY,
            'Content-Type: application/json',
            'Prefer: return=representation'
        ];
    }
}

class Database {
    private $base_url;
    private $headers;
    
    public function __construct() {
        $this->base_url = SupabaseConfig::URL . '/rest/v1/';
        $this->headers = SupabaseConfig::getHeaders();
    }
    
    /**
     * Executa uma consulta GET na API do Supabase
     */
    public function select($table, $columns = '*', $where = '', $order = '', $limit = '') {
        $url = $this->base_url . $table . '?select=' . urlencode($columns);
        
        if (!empty($where)) {
            $url .= '&' . $where;
        }
        
        if (!empty($order)) {
            $url .= '&order=' . urlencode($order);
        }
        
        if (!empty($limit)) {
            $url .= '&limit=' . $limit;
        }
        
        return $this->makeRequest('GET', $url);
    }
    
    /**
     * Insere dados na tabela
     */
    public function insert($table, $data) {
        $url = $this->base_url . $table;
        return $this->makeRequest('POST', $url, $data);
    }
    
    /**
     * Atualiza dados na tabela
     */
    public function update($table, $data, $where) {
        $url = $this->base_url . $table . '?' . $where;
        return $this->makeRequest('PATCH', $url, $data);
    }
    
    /**
     * Deleta registros da tabela
     */
    public function delete($table, $where) {
        $url = $this->base_url . $table . '?' . $where;
        return $this->makeRequest('DELETE', $url);
    }
    
    /**
     * Executa chamada RPC (função personalizada)
     */
    public function rpc($function_name, $params = []) {
        $url = $this->base_url . 'rpc/' . $function_name;
        return $this->makeRequest('POST', $url, $params);
    }
    
    /**
     * Faz a requisição HTTP
     */
    private function makeRequest($method, $url, $data = null) {
        $ch = curl_init();
        
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $this->headers,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_TIMEOUT => 30
        ]);
        
        if ($data && in_array($method, ['POST', 'PATCH'])) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        
        curl_close($ch);
        
        if ($error) {
            throw new Exception("Erro cURL: " . $error);
        }
        
        if ($http_code >= 400) {
            throw new Exception("Erro HTTP: " . $http_code . " - " . $response);
        }
        
        return json_decode($response, true);
    }
}

// Instância global do banco
$db = new Database();
?>