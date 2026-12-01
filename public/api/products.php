<?php
declare(strict_types=1);

header('Content-Type: application/json');

require_once __DIR__ . '/../../src/db.php';

$pdo = db();
$method = $_SERVER['REQUEST_METHOD'];

if (isset($_GET['id'])) {

    if (filter_var($_GET['id'], FILTER_VALIDATE_INT) === false ||
        $_GET['id'] <= 0) {

        http_response_code(404);
        echo json_encode(['error' => 'not found']);
        return;
    }
}

if ($method == 'GET') {

    if (isset($_GET['id'])) {

        $id = $_GET['id'];

        $sql = "SELECT * FROM products WHERE id = :id";
        $statement = $pdo->prepare($sql);
        $statement->bindValue(':id', $id);
        $statement->execute();

        $product = $statement->fetch();

        if ($product) {
            http_response_code(200);
            echo json_encode($product);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'not found']);
        }

    } else {

        $sql = "SELECT * FROM products ORDER BY id";
        $statement = $pdo->prepare($sql);
        $statement->execute();

        $products = $statement->fetchAll();

        http_response_code(200);
        echo json_encode($products);
    }
}

elseif ($method == 'POST') {

    $data = json_decode(file_get_contents('php://input'), true);

    if (!is_array($data)) {
        $data = [];
    }

    $errors = [];

    if (!isset($data['name']) || !is_string($data['name']) ||
        strlen(trim($data['name'])) < 1 ||
        strlen($data['name']) > 100) {

        $errors['name'] = 'Invalid name';
    }

    if (!isset($data['price']) ||
        (!is_int($data['price']) && !is_float($data['price'])) ||
        $data['price'] < 0) {

        $errors['price'] = 'Invalid price';
    }

    $stock = 0;

    if (array_key_exists('stock', $data)) {
        $stock = $data['stock'];

        if (!is_int($stock) || $stock < 0) {
            $errors['stock'] = 'Invalid stock';
        }
    }

    if (count($errors) > 0) {

        http_response_code(422);

        echo json_encode([
            'error' => 'validation',
            'fields' => $errors
        ]);

    } else {

        $name = trim($data['name']);
        $price = $data['price'];

        $sql = "INSERT INTO products (name, price, stock)
                VALUES (:name, :price, :stock)";

        $statement = $pdo->prepare($sql);
        $statement->bindValue(':name', $name);
        $statement->bindValue(':price', $price);
        $statement->bindValue(':stock', $stock);
        $statement->execute();

        $id = $pdo->lastInsertId();

        http_response_code(201);

        echo json_encode([
            'id' => (int)$id,
            'name' => $name,
            'price' => $price,
            'stock' => $stock
        ]);
    }
}

elseif ($method == 'PUT') {

    if (!isset($_GET['id'])) {
        http_response_code(404);
        echo json_encode(['error' => 'not found']);
        return;
    }

    $id = $_GET['id'];

    $sql = "SELECT * FROM products WHERE id = :id";
    $statement = $pdo->prepare($sql);
    $statement->bindValue(':id', $id);
    $statement->execute();

    $product = $statement->fetch();

    if (!$product) {
        http_response_code(404);
        echo json_encode(['error' => 'not found']);
        return;
    }

    $data = json_decode(file_get_contents('php://input'), true);

    if (!is_array($data)) {
        $data = [];
    }

    $errors = [];

    if (!isset($data['name']) || !is_string($data['name']) ||
        strlen(trim($data['name'])) < 1 ||
        strlen($data['name']) > 100) {

        $errors['name'] = 'Invalid name';
    }

    if (!isset($data['price']) ||
        (!is_int($data['price']) && !is_float($data['price'])) ||
        $data['price'] < 0) {

        $errors['price'] = 'Invalid price';
    }

    $stock = 0;

    if (array_key_exists('stock', $data)) {
        $stock = $data['stock'];

        if (!is_int($stock) || $stock < 0) {
            $errors['stock'] = 'Invalid stock';
        }
    }

    if (count($errors) > 0) {

        http_response_code(422);

        echo json_encode([
            'error' => 'validation',
            'fields' => $errors
        ]);

    } else {

        $name = trim($data['name']);
        $price = $data['price'];

        $sql = "UPDATE products
                SET name = :name, price = :price, stock = :stock
                WHERE id = :id";

        $statement = $pdo->prepare($sql);
        $statement->bindValue(':name', $name);
        $statement->bindValue(':price', $price);
        $statement->bindValue(':stock', $stock);
        $statement->bindValue(':id', $id);
        $statement->execute();

        http_response_code(200);

        echo json_encode([
            'id' => (int)$id,
            'name' => $name,
            'price' => $price,
            'stock' => $stock
        ]);
    }
}

elseif ($method == 'DELETE') {

    if (!isset($_GET['id'])) {
        http_response_code(404);
        echo json_encode(['error' => 'not found']);
        return;
    }

    $id = $_GET['id'];

    $sql = "SELECT * FROM products WHERE id = :id";
    $statement = $pdo->prepare($sql);
    $statement->bindValue(':id', $id);
    $statement->execute();

    $product = $statement->fetch();

    if (!$product) {
        http_response_code(404);
        echo json_encode(['error' => 'not found']);
        return;
    }

    $sql = "DELETE FROM products WHERE id = :id";
    $statement = $pdo->prepare($sql);
    $statement->bindValue(':id', $id);
    $statement->execute();

    http_response_code(200);
    echo json_encode(['deleted' => true]);
}

else {
    http_response_code(405);
    echo json_encode(['error' => 'method not allowed']);
}