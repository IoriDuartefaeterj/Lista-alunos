<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matricula = $_POST['matricula'] ?? '';
    $arquivo = 'alunos.txt';

    if ($matricula && file_exists($arquivo)) {
        $linhas = file($arquivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $novasLinhas = [];

        foreach ($linhas as $linha) {
            $dados = explode(';', $linha);
            if ($dados[0] !== $matricula) {
                $novasLinhas[] = $linha;
            }
        }

        $conteudo = empty($novasLinhas) ? '' : implode(PHP_EOL, $novasLinhas) . PHP_EOL;
        file_put_contents($arquivo, $conteudo);
    }
}

header('Location: lista.php');
exit;
