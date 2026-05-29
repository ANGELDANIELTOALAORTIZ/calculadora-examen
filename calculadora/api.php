<?php
// ============================================================================
// CABECERAS (HEADERS) OBLIGATORIAS
// ============================================================================
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST");
header("Content-Type: application/json; charset=UTF-8");

// ============================================================================
// VALIDACIÓN INICIAL: Control del método HTTP
// ============================================================================
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        "ok" => false, 
        "error" => "Método no permitido. Debe ser POST."
    ]);
    exit();
}

// ============================================================================
// RECEPCIÓN Y DECODIFICACIÓN DEL JSON
// ============================================================================
// Se lee el flujo de datos crudo (raw input) enviado en el cuerpo de la petición
$jsonInput = file_get_contents("php://input");
// Se transforma el string JSON en un arreglo asociativo de PHP
$data = json_decode($jsonInput, true);

// ============================================================================
// 1️⃣ VALIDACIÓN: Datos incompletos / Campos vacíos
// ============================================================================
if (!isset($data['op1']) || !isset($data['op2']) || !isset($data['operacion']) || $data['op1'] === '' || $data['op2'] === '') {
    echo json_encode([
        "ok" => false, 
        "error" => "Datos incompletos. Por favor llena ambos campos."
    ]);
    exit();
}

// Asignación de variables una vez comprobada su existencia
$op1 = $data['op1'];
$op2 = $data['op2'];
$operacion = strtolower($data['operacion']);

// ============================================================================
// 2️⃣ VALIDACIÓN: Valores no numéricos
// ============================================================================
if (!is_numeric($op1) || !is_numeric($op2)) {
    echo json_encode([
        "ok" => false, 
        "error" => "Error: Los operadores deben ser números."
    ]);
    exit();
}

// Casteo de tipos: Conversión explícita a flotantes para soportar decimales
$op1 = (float)$op1;
$op2 = (float)$op2;
$resultado = 0;

// ============================================================================
// PROCESAMIENTO DE LA OPERACIÓN MATEMÁTICA
// ============================================================================
switch ($operacion) {
    case 'suma':
        $resultado = $op1 + $op2;
        break;
    case 'resta':
        $resultado = $op1 - $op2;
        break;
    case 'multiplicacion':
        $resultado = $op1 * $op2;
        break;
    case 'division':
        // 3️⃣ VALIDACIÓN: División entre cero
        if ($op2 === 0.0) {
            echo json_encode([
                "ok" => false, 
                "error" => "No es posible dividir entre cero"
            ]);
            exit();
        }
        $resultado = $op1 / $op2;
        break;
    default:
        // 4️⃣ VALIDACIÓN: Operación no configurada en el sistema
        echo json_encode([
            "ok" => false, 
            "error" => "Operación no válida."
        ]);
        exit();
}

// ============================================================================
// RESPUESTA EXITOSA EN FORMATO JSON
// ============================================================================
echo json_encode([
    "ok" => true,
    "resultado" => $resultado
]);