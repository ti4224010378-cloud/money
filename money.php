<?php
$url = "https://open.er-api.com/v6/latest/USD";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);
$rates = $data['rates'];

$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cantidad_usd = floatval($_POST['cantidad']);
    $moneda = $_POST['moneda'];
    $valor = $rates[$moneda];

    $cantidad_convertida = $cantidad_usd * $valor;

    $resultado = "<div class='resultado'>
        $".number_format($cantidad_usd,2)." USD son 
        $".number_format($cantidad_convertida,2)." $moneda
    </div>";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Conversor de Moneda</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #fce4ec, #e3f2fd);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .contenedor {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            width: 350px;
            text-align: center;
        }

        h1 {
            color: #7b1fa2;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-top: 10px;
            color: #555;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            margin-top: 5px;
        }

        button {
            margin-top: 20px;
            background: #ce93d8;
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #ba68c8;
        }

        .resultado {
            margin-top: 20px;
            background: #f3e5f5;
            padding: 15px;
            border-radius: 10px;
            color: #4a148c;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="contenedor">
    <h1>💰 Conversor de Moneda</h1>

    <form method="post">
        <label>Cantidad en USD:</label>
        <input type="number" name="cantidad" step="0.01" required>

        <label>Convertir a:</label>
        <select name="moneda" required>
            <?php foreach ($rates as $codigo => $valor) { ?>
                <option value="<?= $codigo ?>"><?= $codigo ?></option>
            <?php } ?>
        </select>

        <button type="submit">Convertir</button>
    </form>

    <?= $resultado ?>
</div>

</body>
</html>

