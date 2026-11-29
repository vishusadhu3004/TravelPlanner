<?php
require_once __DIR__ . '/../includes/config.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $errors[] = "Please enter both email and password.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Success - set session
            $_SESSION['user_id']   = $user['user_id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role']      = $user['role'];

            header("Location: ../index.php");
            exit;
        } else {
            $errors[] = "Invalid email or password.";
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="auth-shell">
    <div class="auth-side">
        <div class="logo">Travel Planner</div>
        <span class="eyebrow" style="color:#8b5cf6;">Welcome back</span>
        <h2>Your next trip is already taking shape.</h2>
        <p>Log in to pick up your saved trips, check your budget, and manage upcoming bookings.</p>
    </div>
    <div class="auth-form-side">
        <div class="auth-card">
            <h2>Login</h2>

            <?php if (isset($_GET['expired'])): ?>
                <p class="alert alert-error">Your session has expired. Please log in again.</p>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <ul style="margin:0; padding-left:18px;">
                        <?php foreach ($errors as $err): ?>
                            <li><?php echo htmlspecialchars($err); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <label>Email
                    <input type="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                </label>

                <label>Password
                    <input type="password" name="password" required>
                </label>

                <button type="submit">Login</button>
            </form>

            <p class="switch-link">Don't have an account? <a href="register.php">Register here</a>.</p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
