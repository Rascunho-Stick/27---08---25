<?php
 
// 1. Verifica se os dados foram enviados via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 
    // 2. Pega o nome e o email do formulário (com validação básica)
    $nome = isset($_POST['nome']) ? trim($_POST['nome']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
 
    // Se nome ou email estiverem vazios, não faz nada e volta
    if (empty($nome) || empty($email)) {
        header("Location: index.php");
        exit();
    }
 
    $arquivo = 'usuarios.json';
    $dadosAtuais = [];
 
    // 3. Lê os dados existentes do arquivo
    if (file_exists($arquivo)) {
        $conteudoJson = file_get_contents($arquivo);
        $dadosAtuais = json_decode($conteudoJson, true);
    }
 
    // 4. Adiciona o novo usuário ao array de dados
    $dadosAtuais[] = [
        'nome' => $nome,
        'email' => $email
    ];
 
    // 5. Converte o array PHP de volta para uma string JSON
    // JSON_PRETTY_PRINT deixa o arquivo formatado e legível
    $novoConteudoJson = json_encode($dadosAtuais, JSON_PRETTY_PRINT);
 
    // 6. Salva a string JSON de volta no arquivo, sobrescrevendo o conteúdo antigo
    file_put_contents($arquivo, $novoConteudoJson);
 
    // 7. Redireciona o usuário de volta para a página inicial
    header("Location: index.php");
    exit();
 
} else {
    // Se alguém tentar acessar salvar.php diretamente, redireciona
    header("Location: index.php");
    exit();
}
?>