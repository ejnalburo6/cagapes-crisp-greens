#!/usr/bin/env php
<?php
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
require BASE_PATH . '/app/Helpers/Env.php';
App\Helpers\Env::load(BASE_PATH . '/.env');
require BASE_PATH . '/app/Services/Database.php';
require BASE_PATH . '/app/Repositories/UserRepository.php';

use App\Services\Database;
use App\Repositories\UserRepository;

if (PHP_SAPI !== 'cli') { fwrite(STDERR, "CLI only.\n"); exit(1); }
$name = trim((string)readline('Administrator full name: '));
$email = strtolower(trim((string)readline('Administrator email: ')));
echo "Password (input is visible in this basic CLI prompt): ";
$password = trim((string)readline());

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 12 ||
    !preg_match('/[A-Z]/', $password) || !preg_match('/[a-z]/', $password) || !preg_match('/[0-9]/', $password)) {
    fwrite(STDERR, "Invalid details. Password must be at least 12 characters and include uppercase, lowercase, and a number.\n");
    exit(1);
}
try {
    $db = Database::connection();
    $db->beginTransaction();
    $repo = new UserRepository($db);
    if ($repo->findByEmail($email)) throw new RuntimeException('An account with that email already exists.');
    $id = $repo->create($name, $email, password_hash($password, PASSWORD_DEFAULT));
    $repo->assignRole($id, 'Super Administrator');
    $db->commit();
    echo "Super Administrator account created (user ID {$id}). Store credentials securely.\n";
} catch (Throwable $e) {
    if (isset($db) && $db->inTransaction()) $db->rollBack();
    fwrite(STDERR, "Could not create administrator: " . $e->getMessage() . "\n");
    exit(1);
}
