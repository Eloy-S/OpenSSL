
<?php
// PRACTICA 3: FIRMA Y VERIFICACION DIGITAL

$mensaje = "Este es un mensaje confidencial";

// Rutas de los archivos generados en firmaOtra.php
$rutaPrivada = __DIR__ . "/keysCert/privkey.pem";
$rutaCertificado = __DIR__ . "/keysCert/certificado.pem";

// Comprobar que existan los archivos
if (!file_exists($rutaPrivada) || !file_exists($rutaCertificado)) {
    die("Error: No se encuentran las claves o el certificado.");
}

// Cargar la clave privada
$clavePrivada = openssl_pkey_get_private(
    file_get_contents($rutaPrivada)
);

if ($clavePrivada === false) {
    die("Error al cargar la clave privada.");
}

// Cargar la clave publica desde el certificado
$clavePublica = openssl_pkey_get_public(
    file_get_contents($rutaCertificado)
);

if ($clavePublica === false) {
    die("Error al cargar el certificado digital.");
}

// Firmar el mensaje con la clave privada
if (!openssl_sign(
    $mensaje,
    $firma,
    $clavePrivada,
    OPENSSL_ALGO_SHA256
)) {
    die("Error al generar la firma.");
}

// Convertir la firma a Base64
$firmaBase64 = base64_encode($firma);

// Verificar la firma con la clave publica
$resultado = openssl_verify(
    $mensaje,
    $firma,
    $clavePublica,
    OPENSSL_ALGO_SHA256
);

// Mostrar resultados
echo "<h2>Firma y verificacion de mensaje</h2>";

echo "<p><b>Mensaje:</b> "
    . htmlspecialchars($mensaje) . "</p>";

echo "<p><b>Firma en Base64:</b><br>"
    . htmlspecialchars($firmaBase64) . "</p>";

if ($resultado === 1) {
    echo "<h3>Firma valida. El mensaje no fue alterado.</h3>";
} elseif ($resultado === 0) {
    echo "<h3>Firma invalida. El mensaje fue modificado o las claves no coinciden.</h3>";
} else {
    echo "<h3>Error al verificar la firma.</h3>";
}
?>
