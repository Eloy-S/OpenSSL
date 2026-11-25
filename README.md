# 🔐 Laboratorio de Seguridad en PHP con OpenSSL

![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?style=for-the-badge&logo=php&logoColor=white)
![OpenSSL](https://img.shields.io/badge/OpenSSL-Criptografía-721412?style=for-the-badge&logo=openssl&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![WampServer](https://img.shields.io/badge/WampServer-Local-000000?style=for-the-badge&logo=wampserver&logoColor=white)
![OWASP](https://img.shields.io/badge/OWASP-Data_Protection-000000?style=for-the-badge&logo=owasp&logoColor=white)

![Estado](https://img.shields.io/badge/Estado-Completado-brightgreen?style=flat-square)
![Grupo](https://img.shields.io/badge/Grupo-1S3122-blue?style=flat-square)
![Curso](https://img.shields.io/badge/Curso-Desarrollo_Web_VII-orange?style=flat-square)

Implementación y documentación de funciones criptográficas con **OpenSSL** y análisis comparativo con **Libsodium** en PHP, desarrollado bajo los lineamientos de seguridad de **OWASP (Protección de Datos Sensibles)** para la Universidad Tecnológica de Panamá (UTP).

---

## 📋 Tabla de Contenidos

- [🔐 Laboratorio de Seguridad en PHP con OpenSSL](#-laboratorio-de-seguridad-en-php-con-openssl)
  - [📋 Tabla de Contenidos](#-tabla-de-contenidos)
  - [🎯 Objetivos y Contexto OWASP](#-objetivos-y-contexto-owasp)
  - [📁 Estructura del Proyecto](#-estructura-del-proyecto)
  - [📸 Evidencias de Ejecución (Capturas)](#-evidencias-de-ejecución-capturas)
    - [1. Interfaz de Inicio (Formulario de Entrada)](#1-interfaz-de-inicio-formulario-de-entrada)
    - [2. Proceso de Cifrado y Resultados Criptográficos](#2-proceso-de-cifrado-y-resultados-criptográficos)
  - [🛠️ Documentación Técnica de Funciones OpenSSL](#️-documentación-técnica-de-funciones-openssl)
  - [⚡ Alternativa Moderna: Libsodium (`ext-sodium`)](#-alternativa-moderna-libsodium-ext-sodium)
  - [🚀 Instalación y Ejecución Local](#-instalación-y-ejecución-local)
  - [👨‍💻 Información Académica](#-información-académica)

---

## 🎯 Objetivos y Contexto OWASP

Según los estándares de seguridad de **OWASP** (específicamente contra *Cryptographic Failures*), los datos sensibles nunca deben almacenarse ni transmitirse en texto plano. Este laboratorio aborda dos pilares esenciales:

1. **Confidencialidad (Cifrado Simétrico):** Protección de datos en reposo mediante el algoritmo estándar **AES-128-CBC** con vectores de inicialización (`IV`) aleatorios.
2. **Integridad y Autenticidad (Firmas Digitales):** Validación mediante pares de llaves asimétricas **RSA (2048 bits)** y resúmenes criptográficos **SHA-256** para garantizar que la información no ha sido alterada.

---

## 📁 Estructura del Proyecto

```text
OpenSSL/
├── img/
│   ├── inicio.png              # Captura 1: Interfaz inicial del formulario web
│   └── proceso_cifrado.png     # Captura 2: Resultado del cifrado, descifrado y firma
├── keys/
│   ├── private_key.pem         # Llave privada RSA generada localmente
│   └── public_key.pem          # Llave pública RSA generada localmente
├── encriptacion.php            # Módulo de cifrado simétrico AES-128-CBC con formulario
├── Firma.php                   # Módulo de generación de llaves RSA y firma digital
└── README.md                   # Documentación técnica del repositorio
```

---

## 📸 Evidencias de Ejecución (Capturas)

> 💡 **Nota:** Guarda tus dos capturas dentro de la carpeta `img/` con los nombres `inicio.png` y `proceso_cifrado.png` para que se visualicen automáticamente aquí.

### 1. Interfaz de Inicio (Formulario de Entrada)
Vista inicial de la aplicación web adaptada con **Bootstrap 5**, permitiendo al usuario ingresar el texto confidencial o mensaje a proteger antes de ejecutar el proceso criptográfico.

![Interfaz Inicial](img/Inicio_OpenSSL.png)

---

### 2. Proceso de Cifrado y Resultados Criptográficos
Ejecución completa del flujo criptográfico mostrando el texto cifrado codificado en **Base64**, la recuperación íntegra del mensaje mediante descifrado simétrico y la verificación de firmas digitales.

![Proceso de Cifrado](img/Encriptacion_OpenSSL.png)

---

## 🛠️ Documentación Técnica de Funciones OpenSSL

| Función PHP | Propósito General | Parámetros Principales | Valor Devuelto | Proceso Criptográfico Aplicado |
| :--- | :--- | :--- | :--- | :--- |
| `openssl_cipher_iv_length()` | Obtener la longitud exacta en bytes requerida para el Vector de Inicialización (IV). | `$cipher_algo` (ej. `"AES-128-CBC"`). | `int` (longitud en bytes) o `false` si falla. | Determina el tamaño de bloque necesario para inicializar el cifrado simétrico sin errores de longitud. |
| `openssl_random_pseudo_bytes()` | Generar una cadena de bytes aleatorios criptográficamente seguros. | `$length` (tamaño en bytes obtenido del IV). | `string` binario con bytes aleatorios. | Crea un **IV único** por operación para evitar que textos idénticos generen el mismo bloque cifrado. |
| `openssl_encrypt()` | Cifrar datos en texto plano utilizando un algoritmo simétrico y una clave secreta. | `$data`, `$cipher_algo`, `$passphrase`, `$options`, `$iv`. | `string` cifrado (Base64 por defecto) o `false`. | **Confidencialidad:** Transforma el mensaje legible en texto cifrado usando `AES-128-CBC`. |
| `openssl_decrypt()` | Revertir el cifrado simétrico para recuperar la información original. | `$data`, `$cipher_algo`, `$passphrase`, `$options`, `$iv`. | `string` en texto plano original o `false`. | **Descifrado:** Aplica la misma clave secreta e `IV` para restaurar los datos legibles. |
| `openssl_pkey_new()` | Generar un nuevo par de llaves asimétricas (pública y privada). | `$options` (arreglo con `private_key_bits` y `private_key_type`). | Objeto `OpenSSLAsymmetricKey` o `false`. | Crea una infraestructura de clave pública **RSA de 2048 bits**. |
| `openssl_pkey_export()` | Extraer la llave privada del recurso generado a formato legible PEM. | `$key`, `&$output` (variable por referencia). | `bool` (`true` en éxito, `false` en error). | Serializa la llave privada para almacenarla en disco (`private_key.pem`) y firmar datos. |
| `openssl_sign()` | Generar una firma digital sobre un mensaje usando la llave privada. | `$data`, `&$signature`, `$private_key`, `$algorithm` (`OPENSSL_ALGO_SHA256`). | `bool` (`true` si se firmó correctamente). | **Integridad y No Repudio:** Calcula el hash SHA-256 del mensaje y lo cifra con la llave privada. |
| `openssl_verify()` | Comprobar la autenticidad e integridad de una firma digital. | `$data`, `$signature`, `$public_key`, `$algorithm`. | `int`: `1` (válida), `0` (inválida), `-1` (error). | **Verificación:** Descifra la firma con la llave pública y compara el hash con los datos recibidos. |

---

## ⚡ Alternativa Moderna: Libsodium (`ext-sodium`)

A partir de **PHP 7.2**, la extensión **Libsodium** viene integrada de forma nativa y representa el estándar moderno recomendado por **OWASP** para criptografía aplicada en desarrollo web.

| Característica | OpenSSL | Libsodium (`ext-sodium`) |
| :--- | :--- | :--- |
| **Enfoque Principal** | Protocolos de red (TLS/SSL), certificados X.509 y RSA. | Criptografía moderna de alto nivel, cifrado autenticado y hashing de contraseñas. |
| **Configuración** | Requiere gestionar parámetros técnicos (`IV`, paddings, `openssl.cnf`). | *Misuse-resistant* (segura por defecto, sin archivos `.cnf` externos). |
| **Algoritmos Destacados** | AES-CBC/GCM, RSA, SHA-256. | XChaCha20-Poly1305, Ed25519, **Argon2id** (`sodium_crypto_pwhash`). |

---

## 🚀 Instalación y Ejecución Local

1. Clona este repositorio dentro de la carpeta raíz de tu servidor local (`C:\wamp64\www\` o `C:\xampp\htdocs\`):
   ```bash
   git clone https://github.com/Eloy-S/OpenSSL.git
   ```
2. Verifica que la extensión `extension=openssl` esté habilitada en tu archivo `php.ini`.
3. Inicia los servicios de Apache en **WampServer**.
4. Accede desde tu navegador a:
   - **Cifrado Simétrico:** `http://localhost/OpenSSL/encriptacion.php`
   - **Firma Digital:** `http://localhost/OpenSSL/Firma.php`

---

## 👨‍💻 Información Académica

- **Universidad:** Universidad Tecnológica de Panamá (UTP)
- **Facultad:** Facultad de Ingeniería en Sistemas Computacionales (FISC)
- **Asignatura:** Desarrollo Web VII — Grupo `1S3122`
- **Docente:** Ing. Irina Fong
- **Estudiante:** Eloy Samaniego
- **Repositorio:** [github.com/Eloy-S/OpenSSL](https://github.com/Eloy-S/OpenSSL.git)