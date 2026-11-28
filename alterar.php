<?php
$matriculaBuscada = $_GET['matricula'] ?? '';
$alunoEncontrado = null;

if ($matriculaBuscada && file_exists('alunos.txt')) {
    $linhas = file('alunos.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($linhas as $linha) {
        $dados = explode(';', $linha);
        if ($dados[0] === $matriculaBuscada) {
            $alunoEncontrado = $dados;
            break;
        }
    }
}

if (!$alunoEncontrado) {
    die("Aluno não encontrado. <a href='lista.php'>Voltar</a>");
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Alterar Aluno</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .campo { margin-bottom: 12px; }
        label { display: block; font-weight: bold; }
        input[type="text"], input[type="email"] { width: 300px; padding: 6px; }
    </style>
</head>
<body>
    <h2>Alterar Dados do Aluno</h2>
    <form action="alterar.php" method="POST">
        <div class="campo">
            <label>Matrícula:</label>
            <input type="text" name="matricula" value="<?= htmlspecialchars($alunoEncontrado[0]) ?>" readonly>
        </div>
        <div class="campo">
            <label>Nome:</label>
            <input type="text" name="nome" value="<?= htmlspecialchars($alunoEncontrado[1]) ?>" required>
        </div>
        <div class="campo">
            <label>E-mail:</label>
            <input type="email" name="email" value="<?= htmlspecialchars($alunoEncontrado[2]) ?>" required>
        </div>
        <button type="submit">Salvar Alterações</button>
        <a href="listar.php">Cancelar</a>
    </form>
</body>
</html>
