<?php
// Laboratorio: crear un certificado X.509 autofirmado con OpenSSL.
// Este ejemplo es solo para uso local y educativo.

define('OPEN_SSL_CERT_DAYS_VALID', 365);

$configArgs = [
    'private_key_bits' => 2048,
    'private_key_type' => OPENSSL_KEYTYPE_RSA,
];

// Buscar el archivo de configuración disponible en XAMPP/Windows.
$rutasConfig = [
    'C:/wamp64/php/extras/ssl/openssl.cnf',
    'C:/wamp64/bin/apache/apache2.4.65/conf/openssl.cnf',
    'C:/wamp64/bin/php/php8.3.28/extras/ssl',
];
foreach ($rutasConfig as $ruta) {
    if (is_file($ruta)) {
        $configArgs['config'] = $ruta;
        break;
    }
}

$dn = [
    'countryName' => 'PA',
    'localityName' => 'Panama',
    'organizationName' => 'Laboratorio UTP',
    'commonName' => 'Laboratorio OpenSSL',
];

function mostrarErroresOpenSSL(string $etapa): void {
    echo '<p>Error en ' . htmlspecialchars($etapa) . ':</p>';
    while ($error = openssl_error_string()) {
        echo htmlspecialchars($error) . '<br>';
    }
    exit;
}

$clave = openssl_pkey_new($configArgs);
if ($clave === false) {
    mostrarErroresOpenSSL('generación de claves');
}
if (!openssl_pkey_export($clave, $privadaPem, null, $configArgs)) {
    mostrarErroresOpenSSL('exportación de clave privada');
}

$csr = openssl_csr_new($dn, $clave, $configArgs);
if ($csr === false) {
    mostrarErroresOpenSSL('creación de solicitud CSR');
}
if (!openssl_csr_export($csr, $csrPem)) {
    mostrarErroresOpenSSL('exportación de solicitud CSR');
}

$certificado = openssl_csr_sign($csr, null, $clave, OPEN_SSL_CERT_DAYS_VALID, $configArgs);
if ($certificado === false) {
    mostrarErroresOpenSSL('firma del certificado');
}
if (!openssl_x509_export($certificado, $certificadoPem)) {
    mostrarErroresOpenSSL('exportación del certificado');
}

$carpeta = __DIR__ . '/keysCert';
if (!is_dir($carpeta) && !mkdir($carpeta, 0700, true)) {
    exit('No se pudo crear la carpeta keysCert.');
}
$archivos = [
    'solicitud.csr' => $csrPem,
    'certificado.pem' => $certificadoPem,
    'privkey.pem' => $privadaPem,
];
foreach ($archivos as $nombre => $contenido) {
    if (file_put_contents($carpeta . '/' . $nombre, $contenido) === false) {
        exit('No se pudo guardar ' . htmlspecialchars($nombre));
    }
}

echo '<h2>Certificado digital generado correctamente</h2>';
echo '<p>Se creó un par de claves RSA, una solicitud CSR y un certificado X.509 autofirmado.</p>';
echo '<p>Archivos guardados en keysCert: solicitud.csr, certificado.pem y privkey.pem.</p>';
echo '<pre>' . htmlspecialchars($certificadoPem) . '</pre>';
?>
