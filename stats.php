<?php
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {

        case 'GET':
            $stmt = $pdo->query("SELECT * FROM estudiantes ORDER BY id DESC");
            echo json_encode($stmt->fetchAll());
            break;

        case 'POST':
            $data = json_decode(file_get_contents('php://input'), true);
            $stmt = $pdo->prepare("INSERT INTO estudiantes (nombre, cedula, telefono, correo, pais)
                                    VALUES (:nombre, :cedula, :telefono, :correo, :pais)");
            $stmt->execute([
                ':nombre'   => trim($data['nombre'] ?? ''),
                ':cedula'   => trim($data['cedula'] ?? ''),
                ':telefono' => trim($data['telefono'] ?? ''),
                ':correo'   => trim($data['correo'] ?? ''),
                ':pais'     => trim($data['pais'] ?? ''),
            ]);
            echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
            break;

        case 'PUT':
            $data = json_decode(file_get_contents('php://input'), true);
            $stmt = $pdo->prepare("UPDATE estudiantes SET nombre=:nombre, cedula=:cedula,
                                    telefono=:telefono, correo=:correo, pais=:pais WHERE id=:id");
            $stmt->execute([
                ':nombre'   => trim($data['nombre'] ?? ''),
                ':cedula'   => trim($data['cedula'] ?? ''),
                ':telefono' => trim($data['telefono'] ?? ''),
                ':correo'   => trim($data['correo'] ?? ''),
                ':pais'     => trim($data['pais'] ?? ''),
                ':id'       => $data['id'] ?? 0,
            ]);
            echo json_encode(['success' => true]);
            break;

        case 'DELETE':
            $data = json_decode(file_get_contents('php://input'), true);
            $stmt = $pdo->prepare("DELETE FROM estudiantes WHERE id = :id");
            $stmt->execute([':id' => $data['id'] ?? 0]);
            echo json_encode(['success' => true]);
            break;

        default:
            http_response_code(405);
            echo json_encode(['error' => 'Método no permitido']);
    }
} catch (PDOException $e) {
    http_response_code(400);
    echo json_encode(['error' => $e->getMessage()]);
}
