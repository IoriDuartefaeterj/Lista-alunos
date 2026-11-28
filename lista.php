<?php
$arquivo = 'alunos.txt';
$alunos = [];

if (file_exists($arquivo)) {
    $linhas = file($arquivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($linhas as $linha) {
        $alunos[] = explode(';', $linha);
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Listagem de Alunos</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
        .btn { padding: 6px 12px; text-decoration: none; color: white; border-radius: 4px; font-size: 14px; }
        .btn-editar { background-color: #007bff; }
        .btn-excluir { background-color: #dc3545; }
    </style>
</head>
<body>
    <h2>Lista de Alunos</h2>

    <table>
        <thead>
            <tr>
                <th>Matrícula</th>
                <th>Nome</th>
                <th>E-mail</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($alunos)): ?>
                <tr>
                    <td colspan="4">Nenhum aluno cadastrado.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($alunos as $aluno): ?>
                    <?php 
                        $matricula = htmlspecialchars($aluno[0]);
                        $nome = htmlspecialchars($aluno[1]);
                        $email = htmlspecialchars($aluno[2]);
                    ?>
                    <tr>
                        <td><?= $matricula ?></td>
                        <td><?= $nome ?></td>
                        <td><?= $email ?></td>
                        <td>
                            <a href="form_alterar.php?matricula=<?= urlencode($matricula) ?>" class="btn btn-editar">Alterar</a>
                            <a href="form_excluir.php?matricula=<?= urlencode($matricula) ?>" class="btn btn-excluir">Excluir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
