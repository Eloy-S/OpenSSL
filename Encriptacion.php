
<?php
// Laboratorio: cifrado y descifrado con OpenSSL
$texto = "";
$cifrado = "";
$descifrado = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $texto = trim($_POST["mensaje"] ?? "");

    if ($texto === "") {
        $error = "Debes escribir un mensaje.";
    } else {
        // Clave aleatoria de 16 bytes para AES-128
        $clave = random_bytes(16);

        // Generar un vector de inicializacion
        $iv = random_bytes(
            openssl_cipher_iv_length("AES-128-CBC")
        );

        // Cifrar el mensaje
        $cifrado = openssl_encrypt(
            $texto,
            "AES-128-CBC",
            $clave,
            0,
            $iv
        );

        // Descifrar el mensaje
        if ($cifrado !== false) {
            $descifrado = openssl_decrypt(
                $cifrado,
                "AES-128-CBC",
                $clave,
                0,
                $iv
            );
        } else {
            $error = "No se pudo cifrar el mensaje.";
        }
    }
}

function mostrar($valor) {
    return htmlspecialchars(
        (string)$valor,
        ENT_QUOTES,
        "UTF-8"
    );
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laboratorio OpenSSL</title>

<style>
* {
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f3edff;
    margin: 0;
    padding: 40px 15px;
}

.contenedor {
    max-width: 650px;
    margin: auto;
    padding: 30px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 20px #ddd0f5;
}

h1 {
    color: #7041ad;
    text-align: center;
}

p {
    color: #555;
    text-align: center;
}

label {
    display: block;
    margin-bottom: 10px;
    font-weight: bold;
}

textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #bba3e5;
    border-radius: 8px;
    resize: vertical;
    font-family: Arial, sans-serif;
}

button {
    width: 100%;
    background: #8655c7;
    color: white;
    padding: 13px;
    border: none;
    border-radius: 8px;
    margin-top: 15px;
    cursor: pointer;
    font-size: 16px;
}

button:hover {
    background: #6533aa;
}

.resultado {
    background: #f5f0ff;
    border-left: 4px solid #8655c7;
    padding: 15px;
    margin-top: 20px;
    border-radius: 6px;
    overflow-wrap: anywhere;
}

.resultado h3 {
    color: #7041ad;
}

.error {
    color: #a11940;
    font-weight: bold;
}
</style>
</head>

<body>

<div class="contenedor">

    <h1>Laboratorio OpenSSL</h1>
    <p>Cifrado y descifrado de mensajes con AES-128-CBC</p>

    <form method="POST">
        <label>Escribe un mensaje:</label>

        <textarea name="mensaje" rows="4"
          placeholder="Escribe tu mensaje aqui..."
          required><?= mostrar($texto) ?></textarea>

        <button type="submit">
            Cifrar y descifrar
        </button>
    </form>

    <?php if ($error !== ""): ?>
        <p class="error"><?= mostrar($error) ?></p>
    <?php endif; ?>

    <?php if ($cifrado !== false && $cifrado !== ""): ?>
        <div class="resultado">
            <h3>Mensaje original</h3>
            <?= nl2br(mostrar($texto)) ?>

            <h3>Mensaje cifrado</h3>
            <?= mostrar($cifrado) ?>

            <h3>Mensaje descifrado</h3>
            <?= nl2br(mostrar($descifrado)) ?>
        </div>
    <?php endif; ?>

</div>

</body>
</html>

