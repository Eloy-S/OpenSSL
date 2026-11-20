
<?php
if (extension_loaded('openssl')) {
    echo "OpenSSL esta habilitado correctamente.";
} else {
    echo "OpenSSL NO esta habilitado.";
}

echo "<br>";

if (extension_loaded('sodium')) {
    echo "Sodium esta habilitado correctamente.";
} else {
    echo "Sodium NO esta habilitado.";
}
?>
