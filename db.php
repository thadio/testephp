<?php

declare(strict_types=1);

/**
 * Simple SQLite database helper for the clothing store app.
 */
function get_db(): SQLite3
{
    static $db = null;

    if ($db instanceof SQLite3) {
        return $db;
    }

    $dataDir = __DIR__ . DIRECTORY_SEPARATOR . 'data';
    if (!is_dir($dataDir)) {
        mkdir($dataDir, 0775, true);
    }

    $dbPath = $dataDir . DIRECTORY_SEPARATOR . 'store.db';
    $db = new SQLite3($dbPath);
    $db->enableExceptions(true);
    $db->exec('PRAGMA foreign_keys = ON');

    initialize_schema($db);

    return $db;
}

/**
 * Create tables and seed initial data when needed.
 */
function initialize_schema(SQLite3 $db): void
{
    $db->exec(
        'CREATE TABLE IF NOT EXISTS products (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            description TEXT NOT NULL,
            price REAL NOT NULL CHECK(price >= 0),
            colors TEXT NOT NULL,
            sizes TEXT NOT NULL,
            image_url TEXT NOT NULL,
            created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
        )'
    );

    $count = (int) $db->querySingle('SELECT COUNT(*) FROM products');
    if ($count === 0) {
        seed_initial_products($db);
    }
}

/**
 * Populate the database with a few demo items for first-time visits.
 */
function seed_initial_products(SQLite3 $db): void
{
    $products = [
        [
            'Summer Breeze Dress',
            'Vestido leve perfeito para dias ensolarados, com tecido respirável e corte elegante.',
            249.90,
            ['Branco', 'Azul'],
            ['PP', 'P', 'M', 'G'],
            'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=900&q=80',
        ],
        [
            'Urban Explorer Jacket',
            'Jaqueta utilitária com bolsos amplos e acabamento à prova d\'água, ideal para aventura urbana.',
            399.50,
            ['Verde Militar', 'Preto'],
            ['P', 'M', 'G', 'GG'],
            'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=900&q=80',
        ],
        [
            'Luna Silk Blouse',
            'Blusa de seda macia com detalhes em renda, perfeita para ocasiões especiais.',
            189.00,
            ['Champagne', 'Rosa'],
            ['PP', 'P', 'M'],
            'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=900&q=80',
        ],
    ];

    $stmt = $db->prepare(
        'INSERT INTO products (name, description, price, colors, sizes, image_url)
        VALUES (:name, :description, :price, :colors, :sizes, :image_url)'
    );

    foreach ($products as [$name, $description, $price, $colors, $sizes, $imageUrl]) {
        $stmt->bindValue(':name', $name, SQLITE3_TEXT);
        $stmt->bindValue(':description', $description, SQLITE3_TEXT);
        $stmt->bindValue(':price', $price, SQLITE3_FLOAT);
        $stmt->bindValue(':colors', json_encode($colors, JSON_UNESCAPED_UNICODE));
        $stmt->bindValue(':sizes', json_encode($sizes, JSON_UNESCAPED_UNICODE));
        $stmt->bindValue(':image_url', $imageUrl, SQLITE3_TEXT);
        $stmt->execute();
        $stmt->reset();
    }
}

/**
 * Retrieve all products ordered by newest first.
 *
 * @return array<int, array<string, mixed>>
 */
function list_products(): array
{
    $db = get_db();
    $result = $db->query('SELECT * FROM products ORDER BY created_at DESC');

    $products = [];
    while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
        $row['colors'] = json_decode((string) $row['colors'], true) ?? [];
        $row['sizes'] = json_decode((string) $row['sizes'], true) ?? [];
        $products[] = $row;
    }

    return $products;
}

/**
 * Create a product entry.
 */
function create_product(array $data): array
{
    $db = get_db();
    $now = (new DateTimeImmutable())->format('c');

    $stmt = $db->prepare(
        'INSERT INTO products (name, description, price, colors, sizes, image_url, created_at, updated_at)
        VALUES (:name, :description, :price, :colors, :sizes, :image_url, :created_at, :updated_at)'
    );

    bind_product_payload($stmt, $data);
    $stmt->bindValue(':created_at', $now, SQLITE3_TEXT);
    $stmt->bindValue(':updated_at', $now, SQLITE3_TEXT);
    $stmt->execute();

    $id = (int) $db->lastInsertRowID();
    return get_product($id);
}

/**
 * Update a product by ID.
 */
function update_product(int $id, array $data): array
{
    $db = get_db();
    $stmt = $db->prepare(
        'UPDATE products
         SET name = :name,
             description = :description,
             price = :price,
             colors = :colors,
             sizes = :sizes,
             image_url = :image_url,
             updated_at = :updated_at
         WHERE id = :id'
    );

    bind_product_payload($stmt, $data);
    $stmt->bindValue(':updated_at', (new DateTimeImmutable())->format('c'), SQLITE3_TEXT);
    $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
    $stmt->execute();

    return get_product($id);
}

/**
 * Delete a product by ID.
 */
function delete_product(int $id): void
{
    $db = get_db();
    $stmt = $db->prepare('DELETE FROM products WHERE id = :id');
    $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
    $stmt->execute();
}

/**
 * Fetch a single product.
 */
function get_product(int $id): array
{
    $db = get_db();
    $stmt = $db->prepare('SELECT * FROM products WHERE id = :id');
    $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
    $result = $stmt->execute();
    $row = $result->fetchArray(SQLITE3_ASSOC);

    if (!$row) {
        throw new RuntimeException('Produto não encontrado.');
    }

    $row['colors'] = json_decode((string) $row['colors'], true) ?? [];
    $row['sizes'] = json_decode((string) $row['sizes'], true) ?? [];

    return $row;
}

/**
 * Bind common fields used in creates and updates.
 */
function bind_product_payload(SQLite3Stmt $stmt, array $data): void
{
    $name = trim($data['name'] ?? '');
    $description = trim($data['description'] ?? '');
    $price = $data['price'] ?? null;
    $colors = $data['colors'] ?? [];
    $sizes = $data['sizes'] ?? [];
    $imageUrl = trim($data['image_url'] ?? '');

    if ($name === '' || $description === '' || $imageUrl === '') {
        throw new InvalidArgumentException('Preencha os campos obrigatórios.');
    }

    if (!is_numeric($price) || (float) $price < 0) {
        throw new InvalidArgumentException('Informe um preço válido.');
    }

    if (!is_array($colors) || count($colors) === 0) {
        throw new InvalidArgumentException('Selecione ao menos uma cor.');
    }

    if (!is_array($sizes) || count($sizes) === 0) {
        throw new InvalidArgumentException('Selecione ao menos um tamanho.');
    }

    $stmt->bindValue(':name', $name, SQLITE3_TEXT);
    $stmt->bindValue(':description', $description, SQLITE3_TEXT);
    $stmt->bindValue(':price', (float) $price, SQLITE3_FLOAT);
    $stmt->bindValue(':colors', json_encode(array_values($colors), JSON_UNESCAPED_UNICODE), SQLITE3_TEXT);
    $stmt->bindValue(':sizes', json_encode(array_values($sizes), JSON_UNESCAPED_UNICODE), SQLITE3_TEXT);
    $stmt->bindValue(':image_url', $imageUrl, SQLITE3_TEXT);
}

