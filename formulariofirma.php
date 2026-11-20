
<?php
$mensaje = "";
$firmaBase64 = "";
$resultado = "";
$error = "";

function escapar($valor) {
    return htmlspecialchars(
        (string)$valor,
        ENT_QUOTES,
        "UTF-8"
    );
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $mensaje = trim($_POST["mensaje"] ?? "");

    if ($mensaje === "") {
        $error = "Debes escribir un mensaje.";
    } else {

        // Archivos generados en firmaOtra.php
        $rutaPrivada = __DIR__ . "/keysCert/privkey.pem";
        $rutaCertificado = __DIR__ . "/keysCert/certificado.pem";

        if (!is_file($rutaPrivada) ||
            !is_file($rutaCertificado)) {

            $error = "No se encuentran las claves o el certificado.";

        } else {

            // Cargar la clave privada
            $privada = openssl_pkey_get_private(
                file_get_contents($rutaPrivada)
            );

            // Cargar la clave publica
            $publica = openssl_pkey_get_public(
                file_get_contents($rutaCertificado)
            );

            if ($privada === false || $publica === false) {
                $error = "No se pudieron cargar las claves.";
            } else {

                // Firmar el mensaje
                $firmado = openssl_sign(
                    $mensaje,
                    $firma,
                    $privada,
                    OPENSSL_ALGO_SHA256
                );

                if (!$firmado) {
                    $error = "Error al crear la firma.";
                } else {

                    $firmaBase64 = base64_encode($firma);

                    // Verificar la firma
                    $verificacion = openssl_verify(
                        $mensaje,
                        $firma,
                        $publica,
                        OPENSSL_ALGO_SHA256
                    );

                    if ($verificacion === 1) {
                        $resultado = "Firma valida. El mensaje no fue alterado.";
                    } elseif ($verificacion === 0) {
                        $resultado = "Firma invalida.";
                    } else {
                        $resultado = "Error al verificar la firma.";
                    }
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Formulario de Firma Digital</title>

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
    background: white;
    max-width: 650px;
    padding: 30px;
    margin: auto;
    border-radius: 15px;
    box-shadow: 0 5px 20px #ddd0f5;
}

h1 {
    text-align: center;
    color: #7041ad;
}

.descripcion {
    text-align: center;
    color: #555;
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
    resize: vertical;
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
    font-size: 16px;
    cursor: pointer;
}

button:hover {
    background: #6533aa;
}

.resultado {
    background: #f5f0ff;
    padding: 15px;
    margin-top: 20px;
    border-left: 4px solid #8655c7;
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

<h1>Firma Digital con OpenSSL</h1>

<p class="descripcion">
Generacion y verificacion de firmas digitales RSA
</p>

<form method="POST">

<label>Escribe un mensaje:</label>

<textarea name="mensaje" rows="4"
placeholder="Escribe tu mensaje..."
required><?= escapar($mensaje) ?></textarea>

<button type="submit">
Firmar y verificar mensaje
</button>

</form>

<?php if ($error !== ""): ?>
    <p class="error"><?= escapar($error) ?></p>
<?php endif; ?>

<?php if ($firmaBase64 !== ""): ?>

<div class="resultado">

<h3>Mensaje original</h3>
<p><?= nl2br(escapar($mensaje)) ?></p>

<h3>Firma digital en Base64</h3>
<p><?= escapar($firmaBase64) ?></p>

<h3>Resultado de la verificacion</h3>
<p><?= escapar($resultado) ?></p>

</div>

<?php endif; ?>

</div>

</body>
</html>

