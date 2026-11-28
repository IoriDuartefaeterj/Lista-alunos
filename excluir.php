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
    <title>Confirmar Exclusão</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .box { border: 1px solid #dc3545; padding: 15px; max-width: 400px; background-color: #fff8f8; }
        .btn-confirmar { background-color: #dc3545; color: white; border: none; padding: 8px 14px; cursor: pointer; }
    </style>
</head>
<body>
    <h2>Confirmar Exclusão de Aluno</h2>
    <div class="box">
        <p>Tem certeza que deseja excluir o aluno abaixo?</p>
        <p><strong>Matrícula:</strong> <?= htmlspecialchars($alunoEncontrado[0]) ?></p>
        <p><strong>Nome:</strong> <?= htmlspecialchars($alunoEncontrado[1]) ?></p>
        <p><strong>E-mail:</strong> <?= htmlspecialchars($alunoEncontrado[2]) ?></p>

        <form action="exc.php" method="POST">
            <input type="hidden" name="matricula" value="<?= htmlspecialchars($alunoEncontrado[0]) ?>">
            <button type="submit" class="btn-confirmar">Confirmar Exclusão</button>
            <a href="listar.php" style="margin-left: 10px;">Cancelar</a>
        </form>
    </div>
</body>
</html>
