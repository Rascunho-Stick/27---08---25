<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Cadastro com JSON</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
 
  <h2>Cadastro de Usuários em PHP</h2>
 
  <form action="salvar.php" method="post">
    <label for="nome">Nome:</label><br>
    <input type="text" id="nome" name="nome" required><br><br>
 
    <label for="email">Email:</label><br>
    <input type="email" id="email" name="email" required><br><br>
 
    <button type="submit">Cadastrar</button>
  </form>
 
  <hr>
 
  <h3>Usuários cadastrados:</h3>
 
  <table Border="1">
    <thead>
      <tr>
        <th>#</th>
        <th>Nome</th>
        <th>Email</th>
      </tr>
    </thead>
    <tbody>
      <?php
        $arquivo = 'usuarios.json';
 
        // 1. Verifica se o nosso arquivo de dados existe
        if (file_exists($arquivo)) {
            // 2. Lê o conteúdo do arquivo como uma string
            $conteudoJson = file_get_contents($arquivo);
           
            // 3. Decodifica a string JSON para um array PHP
            // O `true` faz com que seja um array associativo
            $dados = json_decode($conteudoJson, true);
 
            // 4. Se houver dados, percorre o array e cria as linhas da tabela
            if ($dados && count($dados) > 0) {
                foreach ($dados as $indice => $usuario) {
                    echo "<tr>
                            <td>" . ($indice + 1) . "</td>
                            <td>" . htmlspecialchars($usuario['nome']) . "</td>
                            <td>" . htmlspecialchars($usuario['email']) . "</td>
                          </tr>";
                }
            } else {
                 // Se o arquivo estiver vazio ou for inválido
                echo "<tr><td colspan='3'>Nenhum usuário cadastrado.</td></tr>";
            }
        } else {
            // Se o arquivo nem existir ainda
            echo "<tr><td colspan='3'>Nenhum usuário cadastrado.</td></tr>";
        }
      ?>
    </tbody>
  </table>
 
</body>
</html>