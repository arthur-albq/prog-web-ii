<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $id          = htmlspecialchars(trim($_POST['id'] ?? ''));
    $title       = htmlspecialchars(trim($_POST['title'] ?? ''));
    $price       = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);
    $description = htmlspecialchars(trim($_POST['description'] ?? ''));
    $category    = htmlspecialchars(trim($_POST['category'] ?? ''));
    $image       = filter_var($_POST['image'] ?? '', FILTER_VALIDATE_URL);

    $erros = [];
    if (empty($id))          $erros[] = "O ID é obrigatório.";
    if (empty($title))       $erros[] = "O título é obrigatório.";
    if ($price === false || $price < 0) $erros[] = "Preço inválido.";
    if (empty($description)) $erros[] = "A descrição é obrigatória.";
    if (empty($category))    $erros[] = "Selecione uma categoria.";

    if (!empty($erros)) {
        echo "<h2>Erros encontrados:</h2>";
        echo "<ul>";
        foreach ($erros as $erro) {
            echo "<li>$erro</li>";
        }
        echo "</ul>";
        echo '<p><a href="javascript:history.back()">Voltar e corrigir</a></p>';
        exit;
    }

    ?>
    <!DOCTYPE html>
    <html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Produto Cadastrado</title>
        <style>
            body { font-family: Arial, sans-serif; max-width: 700px; margin: 40px auto; padding: 20px; }
            h1 { color: #2e7d32; }
            .card { border: 1px solid #ccc; border-radius: 8px; padding: 20px; background: #f9f9f9; }
            .label { font-weight: bold; margin-right: 10px; }
            img { max-width: 100%; height: auto; margin-top: 15px; border-radius: 8px; }
        </style>
    </head>
    <body>

        <h1>Produto Cadastrado com Sucesso!</h1>

        <div class="card">
            <p><span class="label">ID:</span> <?= $id ?></p>
            <p><span class="label">Título:</span> <?= $title ?></p>
            <p><span class="label">Preço:</span> R$ <?= number_format($price, 2, ',', '.') ?></p>
            <p><span class="label">Categoria:</span> <?= ucfirst($category) ?></p>
            <p><span class="label">Descrição:</span><br><?= nl2br($description) ?></p>
            
            <?php if ($image): ?>
                <p><span class="label">Imagem:</span></p>
                <img src="<?= $image ?>" alt="<?= $title ?>">
            <?php else: ?>
                <p><em>Nenhuma imagem fornecida.</em></p>
            <?php endif; ?>
        </div>

        <p style="margin-top: 30px;">
            <a href="cadastro_produto.html">Cadastrar outro produto</a>
        </p>

    </body>
    </html>
    <?php

} else {
    echo "<h2>Erro</h2>";
    echo "<p>Esta página deve ser acessada através do formulário.</p>";
    echo '<a href="cadastro_produto.html">Voltar ao formulário</a>';
}
?>