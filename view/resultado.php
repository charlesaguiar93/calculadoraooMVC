
<?php
// view - processa o que vem do controller e exibe o resultado
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Resultado</title>
<link rel="stylesheet" href="../css/estilo.css">
</head>
<body>

<main class="container">
<h1>Resultado</h1>

<?php if ($error): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php else: ?>
    <p>
        
        <?= $val1 ?>
        <?= match($operacao){
            'somar' => '+',
            'subtrair' => '-',
            'multiplicar' => '×',
            'dividir' => '÷'
        } ?>
        <?= $val2 ?> =
        <strong><?= $resultado ?></strong>
    </p>
<?php endif; ?>

<p><a href="/calculadoraMVC/index.php">Voltar</a></p>

</main>

</body>
</html>
