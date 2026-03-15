<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./style.css">
    <title>Trabalho 01</title>
</head>

<body>
    <form action="#" method="POST">
        <h1>PizzaTech</h1>
        <h2>Novo Pedido</h2>
        <div>
            <label for="nome">Seu nome:</label>
            <input type="text" name="nome" required>
        </div>
        <div>
            <label for="sabor">Escolha o sabor da pizza:</label>
            <select name="sabor" id="sabor">
                <option value="Mussarela">Mussarela - R$50,00</option>
                <option value="Calabresa">Calabresa - R$52,00</option>
                <option value="Portuguesa">Portuguesa - R$60,00</option>
            </select>
        </div>
        <div class="bordas">
            <label>Borda recheada:</label>
            <div>
                <input type="radio" name="borda" id="borda-sim" value="S">
                <label for="borda-sim">Sim (+ R$5,00)</label>
            </div>
            <div>
                <input type="radio" name="borda" id="borda-nao" value="N" checked>
                <label for="borda-nao">Não</label>
            </div>
        </div>
        <div class="bebidas">
            <label>Bebida (Você pode escolher mais de uma):</label>
            <div>
                <input type="checkbox" name="bebida[]" value="Refrigerante lata">
                <label>Refrigerante lata - R$8,00</label>
            </div>
            <div>
                <input type="checkbox" name="bebida[]" value="Refrigerante 2L">
                <label>Refrigerante 2L - R$15,00</label>
            </div>
            <div>
                <input type="checkbox" name="bebida[]" value="Água">
                <label>Água - R$5,00</label>
            </div>
        </div>
        <button type="submit">Finalizar pedido</button>
    </form>
</body>

</html>

<?php if ($_SERVER['REQUEST_METHOD'] == 'POST'): ?>
<?php
            $nome = $_POST['nome']; 
            $sabor = $_POST['sabor'];
            $borda = $_POST['borda'];
            $bebidas = $_POST['bebida'] ?? [];

            // Cálculo do total
            $precos_pizza = [
                'Mussarela' => 50,
                'Calabresa' => 52,
                'Portuguesa' => 60
            ];
            $precos_bebida = [
                'Refrigerante lata' => 8,
                'Refrigerante 2L' => 15,
                'Água' => 5
            ];

            $total = $precos_pizza[$sabor] ?? 0;
            if ($borda == 'S') $total += 5;
            foreach ($bebidas as $b) {
                $total += $precos_bebida[$b] ?? 0;
            }
        ?>

<div class="checkout">
    <h2>Resumo do Pedido</h2>
    <p><strong>Cliente:</strong> <?= $nome ?></p>
    <p><strong>Pizza:</strong> <?= $sabor ?> - R$<?= number_format($precos_pizza[$sabor], 2, ',', '.') ?></p>
    <p><strong>Borda recheada:</strong> <?= $borda == 'S' ? 'Sim (+R$5,00)' : 'Não' ?></p>

    <?php if (!empty($bebidas)): ?>
    <p><strong>Bebidas:</strong></p>
    <ul>
        <?php foreach ($bebidas as $bebida): ?>
        <li><?= $bebida ?> - R$<?= number_format($precos_bebida[$bebida], 2, ',', '.') ?></li>
        <?php endforeach; ?>
    </ul>
    <?php else: ?>
    <p><strong>Bebidas:</strong> Nenhuma</p>
    <?php endif; ?>

    <hr>
    <p class="total"><strong>Total: R$<?= number_format($total, 2, ',', '.') ?></strong></p>
</div>
<?php endif; ?>