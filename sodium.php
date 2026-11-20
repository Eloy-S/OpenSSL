<?php
$mensaje = "";
$cifrado = "";
$descifrado = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $mensaje = trim($_POST["mensaje"] ?? "");

    if ($mensaje === "") {
        $error = "Debes escribir un mensaje.";
    } else {
        // Crear una clave aleatoria
        $clave = sodium_crypto_secretbox_keygen();

        // Crear un numero unico para el cifrado
        $nonce = random_bytes(
            SODIUM_CRYPTO_SECRETBOX_NONCEBYTES
        );

        // Cifrar el mensaje
        $cifradoBinario = sodium_crypto_secretbox(
            $mensaje,
            $nonce,
            $clave
        );

        $cifrado = base64_encode($nonce . $cifradoBinario);

        // Descifrar y verificar
        $descifrado = sodium_crypto_secretbox_open(
            $cifradoBinario,
            $nonce,
            $clave
        );

        if ($descifrado === false) {
            $error = "No se pudo verificar el mensaje.";
        }
    }
}

function escapar($valor) {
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
<title>Laboratorio Libsodium</title>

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
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 5px 20px #ddd0f5;
}

h1 {
    color: #7041ad;
    text-align: center;
}

.descripcion {
    color: #555;
    text-align: center;
}

label {
    display: block;
    font-weight: bold;
    margin-bottom: 10px;
}

textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #bba3e5;
    border-radius: 8px;
    font-family: Arial, sans-serif;
}

button {
    background: #8655c7;
    color: white;
    padding: 13px;
    border: none;
    border-radius: 8px;
    width: 100%;
    margin-top: 15px;
    cursor: pointer;
    font-size: 16px;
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
}
</style>
</head>

<body>

<div class="contenedor">

<h1>Cifrado con Libsodium</h1>

<p class="descripcion">
Proteccion de mensajes mediante cifrado autenticado
</p>

<form method="POST">
    <label>Escribe un mensaje:</label>
    <textarea name="mensaje" rows="4"
        placeholder="Escribe tu mensaje..."
        required><?= escapar($mensaje) ?></textarea>

    <button type="submit">Cifrar y descifrar</button>
</form>

<?php if ($error !== ""): ?>
    <p class="error"><?= escapar($error) ?></p>
<?php endif; ?>

<?php if ($cifrado !== "" && $descifrado !== false): ?>
<div class="resultado">
    <h3>Mensaje original</h3>
    <p><?= nl2br(escapar($mensaje)) ?></p>

    <h3>Mensaje cifrado</h3>
    <p><?= escapar($cifrado) ?></p>

    <h3>Mensaje descifrado</h3>
    <p><?= nl2br(escapar($descifrado)) ?></p>

    <h3>Verificacion</h3>
    <p>Mensaje recuperado correctamente.</p>
</div>
<?php endif; ?>

</div>
</body>
</html>
