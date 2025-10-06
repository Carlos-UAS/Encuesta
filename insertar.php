<?php
// Datos de conexión a la base de datos
$host = 'sql213.byethost7.com';
$db   = 'b7_39482337_Encuesta';
$user = 'b7_39482337';
$pass = 'Jc123456789/*/*';
$charset = 'utf8mb4';

// DSN y opciones para PDO
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,  
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    echo "Error en la conexión a la base de datos: " . $e->getMessage();
    exit();
}

// Obtener datos POST
$correo = $_POST['correo'] ?? '';
$cuenta = $_POST['cuenta'] ?? '';
$turno = $_POST['turno'] ?? '';
$carrera = $_POST['carrera'] ?? '';
$grado = $_POST['grado'] ?? '';
$grupo = $_POST['grupo'] ?? '';
$colonia = $_POST['colonia'] ?? '';
$colonia_otro = $_POST['colonia_otro'] ?? '';
$sexo = $_POST['sexo'] ?? '';
$frecuencia_dispositivos = $_POST['frecuencia_dispositivos'] ?? '';
$horas_redes = $_POST['horas_redes'] ?? '';

// Preguntas sí/no/en ocasiones (1 a 18)
$preguntas = [];
for ($i = 1; $i <= 18; $i++) {
    $preguntas["pregunta$i"] = $_POST["pregunta$i"] ?? '';
}

// Dispositivos (checkboxes) → texto CSV
$dispositivos = $_POST['dispositivos'] ?? [];
$dispositivos_str = implode(',', $dispositivos);

// Insertar en la tabla encuesta_tecnologia
$sql = "INSERT INTO encuesta_tecnologia (
    correo, cuenta, turno, carrera, grado, grupo, colonia, colonia_otro, sexo,
    frecuencia_dispositivos, horas_redes,
    pregunta1, pregunta2, pregunta3, pregunta4, pregunta5, pregunta6, pregunta7, pregunta8,
    pregunta9, pregunta10, pregunta11, pregunta12, pregunta13, pregunta14, pregunta15, pregunta16,
    pregunta17, pregunta18,
    dispositivos
) VALUES (
    :correo, :cuenta, :turno, :carrera, :grado, :grupo, :colonia, :colonia_otro, :sexo,
    :frecuencia_dispositivos, :horas_redes,
    :pregunta1, :pregunta2, :pregunta3, :pregunta4, :pregunta5, :pregunta6, :pregunta7, :pregunta8,
    :pregunta9, :pregunta10, :pregunta11, :pregunta12, :pregunta13, :pregunta14, :pregunta15, :pregunta16,
    :pregunta17, :pregunta18,
    :dispositivos
)";

$stmt = $pdo->prepare($sql);

try {
    $stmt->execute([
        ':correo' => $correo,
        ':cuenta' => $cuenta,
        ':turno' => $turno,
        ':carrera' => $carrera,
        ':grado' => $grado,
        ':grupo' => $grupo,
        ':colonia' => $colonia,
        ':colonia_otro' => $colonia_otro,
        ':sexo' => $sexo,
        ':frecuencia_dispositivos' => $frecuencia_dispositivos,
        ':horas_redes' => $horas_redes,
        ':pregunta1' => $preguntas['pregunta1'],
        ':pregunta2' => $preguntas['pregunta2'],
        ':pregunta3' => $preguntas['pregunta3'],
        ':pregunta4' => $preguntas['pregunta4'],
        ':pregunta5' => $preguntas['pregunta5'],
        ':pregunta6' => $preguntas['pregunta6'],
        ':pregunta7' => $preguntas['pregunta7'],
        ':pregunta8' => $preguntas['pregunta8'],
        ':pregunta9' => $preguntas['pregunta9'],
        ':pregunta10' => $preguntas['pregunta10'],
        ':pregunta11' => $preguntas['pregunta11'],
        ':pregunta12' => $preguntas['pregunta12'],
        ':pregunta13' => $preguntas['pregunta13'],
        ':pregunta14' => $preguntas['pregunta14'],
        ':pregunta15' => $preguntas['pregunta15'],
        ':pregunta16' => $preguntas['pregunta16'],
        ':pregunta17' => $preguntas['pregunta17'],
        ':pregunta18' => $preguntas['pregunta18'],
        ':dispositivos' => $dispositivos_str
    ]);
    echo "Datos guardados correctamente. ¡Gracias por participar!";
} catch (Exception $e) {
    echo "Error al guardar los datos: " . $e->getMessage();
}
?>