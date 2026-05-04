<?php
// Configura o fuso horário padrão para evitar divergências na contagem de horas (Fuso de Brasília/Salvador)
date_default_timezone_set('America/Sao_Paulo'); 

// Configurações de conexão com o banco de dados
$host = 'localhost';
$dbname = 'w5i_challenge';
$user = 'root'; // Ajuste conforme o ambiente (Laragon/XAMPP usa 'root' por padrão)
$pass = '';     // Deixe em branco se não houver senha

try {
    // Inicializa a conexão PDO com os parâmetros definidos acima
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    
    // Configura o PDO para lançar exceções caso ocorra algum erro no banco de dados
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Interrompe a execução e exibe o erro caso a conexão falhe
    die("Erro de conexão: " . $e->getMessage());
}
?>