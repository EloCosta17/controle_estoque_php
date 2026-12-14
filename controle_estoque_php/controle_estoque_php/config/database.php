<?php
// As credenciais locais ficam em config/local.php, arquivo ignorado pelo Git.
// Se local.php ainda não existir, os valores abaixo são usados como padrão.
$config = [
    'host' => '192.168.0.39',
    'dbname' => 'controle_estoque',
    'username' => 'estoque_user',
    'password' => 'Eca20081707'
];

$localConfig = __DIR__ . '/local.php';
if (file_exists($localConfig)) {
    $config = array_merge($config, require $localConfig);
}

try {
    $pdo = new PDO(
        "mysql:host={$config['host']};dbname={$config['dbname']};charset=utf8mb4",
        $config['username'],
        $config['password'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    // Não exiba credenciais ou detalhes internos do banco aos visitantes.
    exit('Não foi possível conectar ao banco de dados. Confira config/local.php e o serviço MySQL.');
}
