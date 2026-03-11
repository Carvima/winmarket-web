<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Método no permitido.'], 405);
}

try {
    $email = cleanString($_POST['email'] ?? '');

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        jsonResponse(['success' => false, 'message' => 'Email no válido.'], 422);
    }

    $sql = "INSERT INTO newsletter (email, activo, origen)
            VALUES (:email, 1, 'web')
            ON DUPLICATE KEY UPDATE activo = 1";

    $stmt = db()->prepare($sql);
    $stmt->execute([':email' => $email]);

    jsonResponse([
        'success' => true,
        'message' => 'Suscripción guardada correctamente.'
    ]);
} catch (Throwable $e) {
    jsonResponse([
        'success' => false,
        'message' => 'No se pudo guardar la suscripción.'
    ], 500);
}