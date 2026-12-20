<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($fullName === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        header("Location: auth.php?mode=register&auth_error=invalid_input");
        exit();
    }

    $check = $pdo->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
    $check->execute(['email' => $email]);
    if ($check->fetch()) {
        header("Location: auth.php?mode=register&auth_error=email_exists");
        exit();
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare(
        "INSERT INTO users (full_name, email, password_hash) VALUES (:name, :email, :hash)"
    );
    $stmt->execute([
        'name'  => $fullName,
        'email' => $email,
        'hash'  => $hash,
    ]);

    session_regenerate_id(true);
    $_SESSION['user_id']    = $pdo->lastInsertId();
    $_SESSION['user_name']  = $fullName;
    $_SESSION['user_email'] = $email;
    $_SESSION['user_role']  = 'customer';

    header("Location: index.php");
    exit();
}

header("Location: auth.php?mode=register");
exit();