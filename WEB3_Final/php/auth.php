<?php
require_once __DIR__ . '/db.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function auth_redirect_back() {
    $target = $_SERVER['REQUEST_URI'] ?? 'index.php';
    header("Location: " . $target);
    exit;
}

function auth_flash($type, $message) {
    $_SESSION['auth_flash'] = ['type' => $type, 'message' => $message];
}

function auth_set_login($user) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['user_name'] = $user['first_name'];
    $_SESSION['user_email'] = $user['email'];
}

function auth_remember_user($pdo, $userId) {
    $selector = bin2hex(random_bytes(9));
    $validator = bin2hex(random_bytes(32));
    $tokenHash = hash('sha256', $validator);
    $expires = date('Y-m-d H:i:s', time() + (30 * 24 * 60 * 60));

    $stmt = $pdo->prepare(
        "INSERT INTO remember_tokens (user_id, selector, token_hash, expires_at)
         VALUES (:user_id, :selector, :token_hash, :expires_at)"
    );
    $stmt->execute([
        ':user_id' => $userId,
        ':selector' => $selector,
        ':token_hash' => $tokenHash,
        ':expires_at' => $expires
    ]);

    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    setcookie('edusource_remember', $selector . ':' . $validator, [
        'expires' => time() + (30 * 24 * 60 * 60),
        'path' => '/',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
}

function auth_clear_remember_cookie($pdo) {
    if (!empty($_COOKIE['edusource_remember'])) {
        $parts = explode(':', $_COOKIE['edusource_remember'], 2);
        if (count($parts) === 2) {
            $stmt = $pdo->prepare("DELETE FROM remember_tokens WHERE selector = ?");
            $stmt->execute([$parts[0]]);
        }
    }
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    setcookie('edusource_remember', '', [
        'expires' => time() - 3600,
        'path' => '/',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
}

if (empty($_SESSION['user_id']) && !empty($_COOKIE['edusource_remember'])) {
    $parts = explode(':', $_COOKIE['edusource_remember'], 2);
    if (count($parts) === 2) {
        [$selector, $validator] = $parts;
        $stmt = $pdo->prepare(
            "SELECT rt.user_id, rt.token_hash, rt.expires_at, u.first_name, u.email
             FROM remember_tokens rt
             JOIN users u ON u.id = rt.user_id
             WHERE rt.selector = ? LIMIT 1"
        );
        $stmt->execute([$selector]);
        $remembered = $stmt->fetch();

        if ($remembered && strtotime($remembered['expires_at']) > time()
            && hash_equals($remembered['token_hash'], hash('sha256', $validator))) {
            auth_set_login($remembered);
        } else {
            auth_clear_remember_cookie($pdo);
        }
    } else {
        auth_clear_remember_cookie($pdo);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['auth_action'])) {
    $submittedToken = $_POST['csrf_token'] ?? '';

    if (!is_string($submittedToken) || !hash_equals($_SESSION['csrf_token'], $submittedToken)) {
        auth_flash('danger', 'Your session expired. Please try again.');
        auth_redirect_back();
    }

    $action = $_POST['auth_action'];

    if ($action === 'register') {
        $firstName = trim($_POST['firstNameLabel'] ?? '');
        $lastName = trim($_POST['lastNameLabel'] ?? '');
        $email = strtolower(trim($_POST['emailAddLabel'] ?? ''));
        $password = $_POST['passwordMainLabel'] ?? '';
        $confirmPassword = $_POST['passwordConLabel'] ?? '';

        if ($firstName === '' || $lastName === '' || $email === '' || $password === '' || $confirmPassword === '') {
            auth_flash('danger', 'Please complete all registration fields.');
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            auth_flash('danger', 'Please enter a valid email address.');
        } elseif (strlen($password) < 8) {
            auth_flash('danger', 'Your password must be at least 8 characters long.');
        } elseif ($password !== $confirmPassword) {
            auth_flash('danger', 'The passwords do not match.');
        } else {
            $check = $pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
            $check->execute([$email]);

            if ($check->fetch()) {
                auth_flash('danger', 'An account with that email address already exists.');
            } else {
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $insert = $pdo->prepare(
                    "INSERT INTO users (first_name, last_name, email, password_hash)
                     VALUES (:first_name, :last_name, :email, :password_hash)"
                );
                $insert->execute([
                    ':first_name' => $firstName,
                    ':last_name' => $lastName,
                    ':email' => $email,
                    ':password_hash' => $passwordHash
                ]);

                $user = [
                    'id' => $pdo->lastInsertId(),
                    'first_name' => $firstName,
                    'email' => $email
                ];
                auth_set_login($user);
                auth_flash('success', 'Your EduSource Jamaica account has been created.');
            }
        }
        auth_redirect_back();
    }

    if ($action === 'login') {
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            auth_flash('danger', 'Enter your email address and password.');
        } else {
            $stmt = $pdo->prepare("SELECT id, first_name, email, password_hash FROM users WHERE email = ? LIMIT 1");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                auth_set_login($user);

                if (!empty($_POST['stayLoggedIn'])) {
                    auth_remember_user($pdo, $user['id']);
                } else {
                    auth_clear_remember_cookie($pdo);
                }
                auth_flash('success', 'You are now logged in.');
            } else {
                auth_flash('danger', 'Incorrect email address or password.');
            }
        }
        auth_redirect_back();
    }

    if ($action === 'logout') {
        auth_clear_remember_cookie($pdo);
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => 'Lax'
            ]);
        }
        session_destroy();
        session_start();
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        auth_flash('success', 'You have been logged out.');
        auth_redirect_back();
    }
}
