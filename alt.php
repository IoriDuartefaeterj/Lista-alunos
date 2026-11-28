<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matricula = $_POST['matricula'] ?? '';
    $novoNome = str_replace(';', '', trim($_POST['nome'] ?? '')); // Remove ';' para não quebrar o formato
    $novoEmail = str_replace(';', '', trim($_POST['email'] ?? ''));

    $arquivo = 'alunos.txt';

    if ($matricula && file_exists($arquivo)) {
        $linhas = file($arquivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $novasLinhas = [];

        foreach ($linhas as $linha) {
            $dados = explode(';', $linha);
            if ($dados[0] === $matricula) {
                $novasLinhas[] = "$matricula;$novoNome;$novoEmail";
            } else {
                $novasLinhas[] = $linha;
            }
        }

        file_put_contents($arquivo, implode(PHP_EOL, $novasLinhas) . PHP_EOL);
    }
}

header('Location: lista.php');
exit;
