<?php
// Configurações do Banco de Dados
$host = "localhost";
$port = "5432";
$dbname = "postgres"; // <--- ALTERE AQUI PARA O NOME DO SEU BANCO
$user = "postgres";            // <--- ALTERE SE O USUÁRIO FOR OUTRO
$password = "123";       // <--- COLOQUE SUA SENHA AQUI

// Conecta ao banco
$conn_string = "host=$host port=$port dbname=$dbname user=$user password=$password";
$dbconn = pg_connect($conn_string);

if (!$dbconn) {
    die("Erro: Não foi possível conectar ao banco de dados.");
}

// Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Recebe os dados do HTML (usando pg_escape_string para segurança básica)
    $nome = pg_escape_string($dbconn, $_POST['nome']);
    $cep = pg_escape_string($dbconn, $_POST['cep']);
    $telefone = pg_escape_string($dbconn, $_POST['telefone']);

    // Prepara o comando SQL
    $sql = "INSERT INTO clientes (nome, cep, telefone) VALUES ('$nome', '$cep', '$telefone')";

    // Executa
    $resultado = pg_query($dbconn, $sql);

    if ($resultado) {
        echo "<h1>Sucesso!</h1>";
        echo "<p>Cliente <strong>$nome</strong> cadastrado corretamente.</p>";
        echo "<br><a href='formulario.html'>Voltar e cadastrar outro</a>";
    } else {
        echo "<h1>Erro ao salvar.</h1>";
        echo pg_last_error($dbconn);
    }
}

// Fecha a conexão
pg_close($dbconn);
?>