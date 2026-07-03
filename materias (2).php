<?php
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {

        case 'GET':
            // Historial de notas: incluye nombre del estudiante y curso
            $stmt = $pdo->query("
                SELECT c.*, e.nombre AS estudiante_nombre, m.ncurso AS materia_nombre
                FROM calificaciones c
                JOIN estudiantes e ON e.id = c.estudiante_id
                JOIN materias m ON m.id = c.materia_id
                ORDER BY c.id DESC
            ");
            echo json_encode($stmt->fetchAll());
            break;

        case 'POST':
            $data = json_decode(file_get_contents('php://input'), true);
            // nota_final es una columna generada automáticamente (STORED) en la base de datos,
            // por lo que se calcula sola: (devocionales+cotidianos+complementarios+proyectos)/4
            $stmt = $pdo->prepare("INSERT INTO calificaciones
                (estudiante_id, materia_id, devocionales, cotidianos, complementarios, proyectos)
                VALUES (:estudiante_id, :materia_id, :devocionales, :cotidianos, :complementarios, :proyectos)");
            $stmt->execute([
                ':estudiante_id'   => $data['estudiante_id'] ?? 0,
                ':materia_id'      => $data['materia_id'] ?? 0,
                ':devocionales'    => $data['devocionales'] ?? 0,
                ':cotidianos'      => $data['cotidianos'] ?? 0,
                ':complementarios' => $data['complementarios'] ?? 0,
                ':proyectos'       => $data['proyectos'] ?? 0,
            ]);
            echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
            break;

        case 'PUT':
            $data = json_decode(file_get_contents('php://input'), true);
            $stmt = $pdo->prepare("UPDATE calificaciones SET
                estudiante_id=:estudiante_id, materia_id=:materia_id,
                devocionales=:devocionales, cotidianos=:cotidianos,
                complementarios=:complementarios, proyectos=:proyectos
                WHERE id=:id");
            $stmt->execute([
                ':estudiante_id'   => $data['estudiante_id'] ?? 0,
                ':materia_id'      => $data['materia_id'] ?? 0,
                ':devocionales'    => $data['devocionales'] ?? 0,
                ':cotidianos'      => $data['cotidianos'] ?? 0,
                ':complementarios' => $data['complementarios'] ?? 0,
                ':proyectos'       => $data['proyectos'] ?? 0,
                ':id'              => $data['id'] ?? 0,
            ]);
            echo json_encode(['success' => true]);
            break;

        case 'DELETE':
            $data = json_decode(file_get_contents('php://input'), true);
            $stmt = $pdo->prepare("DELETE FROM calificaciones WHERE id = :id");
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
