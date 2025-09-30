<?php
// --- Production Error Handling ---
// En un entorno de producción, es mejor registrar los errores que mostrarlos.
ini_set('display_errors', 0); // No mostrar errores de PHP al usuario final.
ini_set('log_errors', 1); // Registrar errores en un archivo de log del servidor.

// Solo procesar si el método es POST.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    // Si alguien intenta acceder al script directamente, lo redirigimos a la página de inicio.
    header("Location: /bauhaus%20web/index.html");
    exit();
}

// 1. Configuración de la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bauhausproyecto";

// 2. Obtener y limpiar los datos del formulario
$nombre = trim($_POST['nombre'] ?? '');
$username = trim($_POST['username'] ?? '');
$pais = trim($_POST['pais'] ?? '');

// 3. Validar que los campos no estén vacíos
if (empty($nombre) || empty($username) || empty($pais)) {
    // Si hay un error, redirigimos de vuelta al formulario con un mensaje.
    header("Location: /bauhaus%20web/sitio/contacto.html?error=emptyfields");
    exit();
}

// Habilitar reportes de error para la conexión a la base de datos
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    // 4. Conectar a la base de datos
    $conn = new mysqli($servername, $username, $password, $dbname);

    // 5. Comprobar si el usuario ya existe
    $stmt = $conn->prepare("SELECT id FROM subscribers WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // Si el usuario ya existe, redirigimos con un mensaje de error.
        header("Location: /bauhaus%20web/sitio/contacto.html?error=usertaken&username=" . urlencode($username));
        exit();
    } else {
        // 6. Insertar el nuevo usuario
        $stmt_insert = $conn->prepare("INSERT INTO subscribers (nombre, username, pais) VALUES (?, ?, ?)");
        $stmt_insert->bind_param("sss", $nombre, $username, $pais);
        $stmt_insert->execute();

        // 7. Redirigir a la página de inicio con un mensaje de éxito
        header("Location: /bauhaus%20web/index.html?registration=success");
        exit();
    }
} catch (mysqli_sql_exception $e) {
    // Si hay un error de base de datos, redirigimos con un error genérico.
    header("Location: /bauhaus%20web/sitio/contacto.html?error=dberror");
    exit();
}
?>
