<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>lista de produtos</title>
</head>
<body>
    <h1>Produtos</h1>
    <a href="/?action=creat">Novo produto</a>
    <ul>
        <?php foreach ($produtos as $produtos): ?>
            <li>
                <?php echo $produto['nome']. '-R$' . $produto['preco'];?>
                <a href='/action=delete&id=<?php echo $produto['id']; ?>'>Excluir</a>
            </li>
            <?php endforeach; ?>
    </ul>
</body>
</html>