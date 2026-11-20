
<?php
// Datos que queremos firmar
$datos = "Este texto sera firmado. Gracias por su atencion.";

// Configuracion de OpenSSL
$rutasConfig = [
    'C:/wamp64/php/extras/ssl/openssl.cnf',
    'C:/wamp64/bin/apache/apache2.4.65/conf/openssl.cnf',
    'C:/wamp64/bin/php/php8.3.28/extras/ssl'
    
];

$configArgs = [
    'private_key_bits' => 2048,
    'private_key_type' => OPENSSL_KEYTYPE_RSA
];

// Buscar un archivo de configuracion existente
foreach ($rutasConfig as $ruta) {
    if (is_file($ruta)) {
        $configArgs['config'] = $ruta;
        break;
    }
}

// Carpeta para guardar las claves
$carpeta = __DIR__ . '/keys';

if (!is_dir($carpeta)) {
    mkdir($carpeta, 0700, true);
}

// Generar las claves RSA
$claves = openssl_pkey_new($configArgs);

if ($claves === false) {
    echo "Error al generar las claves:<br>";
    while ($error = openssl_error_string()) {
        echo htmlspecialchars($error) . "<br>";
    }
    exit;
}

// Obtener clave publica
$detalles = openssl_pkey_get_details($claves);
$clavePublica = $detalles['key'];

// Obtener clave privada
if (!openssl_pkey_export($claves, $clavePrivada, null, $configArgs)) {
    die("Error al exportar la clave privada.");
}

// Guardar las claves
file_put_contents($carpeta . '/private_key.pem', $clavePrivada);
file_put_contents($carpeta . '/public_key.pem', $clavePublica);

// Generar firma digital
if (!openssl_sign($datos, $firma, $clavePrivada, OPENSSL_ALGO_SHA256)) {
    die("Error al firmar el mensaje.");
}

// Guardar firma
file_put_contents($carpeta . '/signature.dat', $firma);

// Verificar firma
$resultado = openssl_verify(
    $datos,
    $firma,
    $clavePublica,
    OPENSSL_ALGO_SHA256
);

echo "<h2>Laboratorio de firma digital</h2>";
echo "<p><b>Mensaje:</b> " . htmlspecialchars($datos) . "</p>";

if ($resultado === 1) {
    echo "<p>Firma valida. El mensaje no fue alterado.</p>";
} elseif ($resultado === 0) {
    echo "<p>Firma invalida. El mensaje fue alterado.</p>";
} else {
    echo "<p>Error al verificar la firma.</p>";
}
?>
