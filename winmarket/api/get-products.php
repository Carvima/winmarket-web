<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

try {
    $sql = "SELECT p.id, p.nombre, p.slug, p.descripcion_corta, p.precio, p.destacado,
                   c.nombre AS categoria
            FROM productos p
            LEFT JOIN categorias c ON c.id = p.categoria_id
            WHERE p.activo = 1
            ORDER BY p.destacado DESC, p.nombre ASC";

    $stmt = db()->query($sql);
    $products = $stmt->fetchAll();

    jsonResponse([
        'success' => true,
        'products' => $products
    ]);
} catch (Throwable $e) {
    jsonResponse([
        'success' => false,
        'message' => 'Error al obtener productos.'
    ], 500);
}