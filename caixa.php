<?php
session_start();

// Inicializa saldo e extrato
if (!isset($_SESSION['saldo'])) {
    $_SESSION['saldo'] = 0;
    $_SESSION['extrato'] = [];
}

$msg = "";

// Processa ações
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $valor = floatval($_POST['valor']);

    if ($_POST['acao'] == "depositar") {
        if ($valor > 0) {
            $_SESSION['saldo'] += $valor;
            $_SESSION['extrato'][] = "Depósito: + R$ " . number_format($valor, 2, ',', '.');
            $msg = "Depósito realizado com sucesso!";
        } else {
            $msg = "Valor inválido.";
        }
    }

    if ($_POST['acao'] == "sacar") {
        if ($valor > 0 && $valor <= $_SESSION['saldo']) {
            $_SESSION['saldo'] -= $valor;
            $_SESSION['extrato'][] = "Saque: - R$ " . number_format($valor, 2, ',', '.');
            $msg = "Saque realizado com sucesso!";
        } else {
            $msg = "Saldo insuficiente ou valor inválido!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Caixa Eletrônico</title>

<style>
body {
    font-family: Arial;
    background: #f4f4f4;
    text-align: center;
}

.container {
    background: white;
    padding: 20px;
    width: 350px;
    margin: 50px auto;
    border-radius: 10px;
    box-shadow: 0px 0px 10px #ccc;
}

input {
    padding: 8px;
    margin: 5px;
    width: 80%;
}

button {
    padding: 10px;
    margin: 5px;
    border: none;
    background: #007BFF;
    color: white;
    cursor: pointer;
    border-radius: 5px;
}

button:hover {
    background: #0056b3;
}

.extrato {
    text-align: left;
    margin-top: 15px;
    max-height: 150px;
    overflow-y: auto;
}

.msg {
    color: green;
    font-weight: bold;
}
</style>

</head>
<body>

<div class="container">
    <h2>💳 Caixa Eletrônico</h2>

    <p><strong>Saldo:</strong> R$ <?php echo number_format($_SESSION['saldo'], 2, ',', '.'); ?></p>

    <?php if ($msg != "") { ?>
        <p class="msg"><?php echo $msg; ?></p>
    <?php } ?>

    <form method="POST">
        <input type="number" step="0.01" name="valor" placeholder="Digite o valor" required><br>

        <button name="acao" value="depositar">Depositar</button>
        <button name="acao" value="sacar">Sacar</button>
    </form>

    <div class="extrato">
        <h3>Extrato</h3>
        <?php
        if (empty($_SESSION['extrato'])) {
            echo "Nenhuma movimentação.";
        } else {
            foreach ($_SESSION['extrato'] as $item) {
                echo "<p>$item</p>";
            }
        }
        ?>
    </div>
</div>

</body>
</html>