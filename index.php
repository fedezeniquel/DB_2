<?php
// --- Parámetros de conexión (XAMPP defaults) ---
$host = 'localhost';
$db   = 'gymtrackpro';
$user = 'root';
$pass = '';

// --- Conexión MySQLi orientada a objetos ---
$conn = new mysqli($host, $user, $pass, $db);

// --- Manejo de error de conexión ---
if ($conn->connect_error) {
    die('Error de conexión: ' . $conn->connect_error);
}

// --- Charset: importante para tildes y caracteres especiales ---
$conn->set_charset('utf8mb4');

// ... lógica de la página ...

$conn->close();
?>

<?php
// ── Conexión ─────────────────────────────────────────────────
$conn = new mysqli('localhost', 'root', '', 'gymtrackpro');
if ($conn->connect_error) die('Error: ' . $conn->connect_error);
$conn->set_charset('utf8mb4');

// ── Variables de estado ───────────────────────────────────────
$consulta  = '';   // Lo que escribió el usuario
$resultados = [];  // Filas devueltas por MySQL
$columnas   = [];  // Nombres de columnas del resultado
$error      = '';  // Mensaje de error si la consulta falla

// ── Procesar solo cuando llegan datos por POST ────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Recuperar el texto del campo 'consulta'
    $consulta = trim($_POST['consulta'] ?? '');

    if ($consulta !== '') {
        // Intentar ejecutar la consulta en MySQL
        $res = $conn->query($consulta);

        if ($res === false) {
            // MySQL devolvió un error
            $error = 'Error SQL: ' . $conn->error;

        } elseif ($res === true) {
            // Consulta de escritura (INSERT, UPDATE, DELETE)
            // No hay filas que mostrar
            $error = 'Consulta ejecutada correctamente (sin filas de resultado).';

        } else {
            // Consulta SELECT: traer columnas y filas
            $columnas = $res->fetch_fields();  // Metadata de columnas
            while ($fila = $res->fetch_assoc()) {
                $resultados[] = $fila;
            }
            $res->free();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Paso 2 — Auto-proceso</title>
    <style>
        body  { font-family: Arial, sans-serif; margin: 30px; }
        input[type=text] { width: 500px; padding: 8px; font-size: 14px; }
        button { padding: 8px 20px; font-size: 14px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th    { background: #1F4E79; color: white; padding: 8px; text-align: left; }
        td    { border: 1px solid #ccc; padding: 8px; }
        tr:nth-child(even) td { background: #f2f2f2; }
        .error  { color: #c00; font-weight: bold; margin-top: 10px; }
        .info   { color: #1F4E79; margin-top: 10px; }
    </style>
</head>
<body>
    <h2>Consulta SQL sobre gymtrackpro</h2>

    <form action="" method="POST">
        <input type="text" name="consulta"
               value="<?= htmlspecialchars($consulta) ?>"
               placeholder="SELECT * FROM alumno">
        &nbsp;
        <button type="submit">Ejecutar</button>
    </form>

    <!-- Mostrar error si hubo uno -->
    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <!-- Mostrar tabla de resultados si hay filas -->
    <?php if (!empty($resultados)): ?>
        <p class="info">
            <?= count($resultados) ?> fila(s) devuelta(s).
        </p>
        <table>
            <tr>
                <!-- Encabezados dinámicos: nombre de cada columna -->
                <?php foreach ($columnas as $col): ?>
                    <th><?= htmlspecialchars($col->name) ?></th>
                <?php endforeach; ?>
            </tr>
            <?php foreach ($resultados as $fila): ?>
            <tr>
                <?php foreach ($fila as $clave => $valor): ?>
                    <td>
                        <?php
                        // Si el valor parece JSON, lo formateamos
                        $decoded = json_decode($valor, true);
                        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                            echo '<code>' . htmlspecialchars(
                                json_encode($decoded, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
                            ) . '</code>';
                        } else {
                            echo htmlspecialchars((string)($valor ?? 'NULL'));
                        }
                        ?>
                    </td>
                <?php endforeach; ?>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

</body>
</html>
<?php $conn->close(); ?>
