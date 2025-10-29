<?php

declare(strict_types=1);

require __DIR__ . '/db.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

    if ($method === 'GET') {
        respond(['products' => list_products()]);
    }

    if ($method === 'POST') {
        $action = $_POST['action'] ?? '';

        switch ($action) {
            case 'create':
                $product = create_product([
                    'name' => $_POST['name'] ?? '',
                    'description' => $_POST['description'] ?? '',
                    'price' => $_POST['price'] ?? '',
                    'colors' => $_POST['colors'] ?? [],
                    'sizes' => $_POST['sizes'] ?? [],
                    'image_url' => $_POST['image_url'] ?? '',
                ]);

                respond(['product' => $product], 201);
                break;

            case 'update':
                $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
                if ($id <= 0) {
                    throw new InvalidArgumentException('ID inválido.');
                }

                $product = update_product($id, [
                    'name' => $_POST['name'] ?? '',
                    'description' => $_POST['description'] ?? '',
                    'price' => $_POST['price'] ?? '',
                    'colors' => $_POST['colors'] ?? [],
                    'sizes' => $_POST['sizes'] ?? [],
                    'image_url' => $_POST['image_url'] ?? '',
                ]);

                respond(['product' => $product]);
                break;

            case 'delete':
                $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
                if ($id <= 0) {
                    throw new InvalidArgumentException('ID inválido.');
                }

                delete_product($id);
                respond(['message' => 'Produto removido.']);
                break;

            default:
                respond(['error' => 'Ação não suportada.'], 400);
        }
    }

    respond(['error' => 'Método não suportado.'], 405);
} catch (InvalidArgumentException $exception) {
    respond(['error' => $exception->getMessage()], 422);
} catch (Throwable $exception) {
    respond(['error' => 'Erro inesperado: ' . $exception->getMessage()], 500);
}

/**
 * Output a JSON response with HTTP status.
 */
function respond(array $payload, int $status = 200): void
{
    http_response_code($status);
    echo json_encode(
        $payload,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT
    );
    exit;
}

