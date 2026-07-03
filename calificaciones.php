<?php
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json; charset=utf-8');

try {
    $totalEstudiantes = $pdo->query("SELECT COUNT(*) FROM estudiantes")->fetchColumn();
    $totalMaterias    = $pdo->query("SELECT COUNT(*) FROM materias")->fetchColumn();
    $totalNotas       = $pdo->query("SELECT COUNT(*) FROM calificaciones")->fetchColumn();
    $promedioGeneral  = $pdo->query("SELECT ROUND(AVG(nota_final),2) FROM calificaciones")->fetchColumn();

    // Últimas 5 calificaciones para el historial reciente
    $recientes = $pdo->query("
        SELECT c.id, e.nombre AS estudiante, m.ncurso AS materia, c.nota_final, c.creado_en
        FROM calificaciones c
        JOIN estudiantes e ON e.id = c.estudiante_id
        JOIN materias m ON m.id = c.materia_id
        ORDER BY c.id DESC
        LIMIT 5
    ")->fetchAll();

    echo json_encode([
        'total_estudiantes' => (int)$totalEstudiantes,
        'total_materias'    => (int)$totalMaterias,
        'total_notas'       => (int)$totalNotas,
        'promedio_general'  => $promedioGeneral ?: 0,
        'recientes'         => $recientes,
    ]);
} catch (PDOException $e) {
    http_response_code(400);
    echo json_encode(['error' => $e->getMessage()]);
}
