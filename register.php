<?php
require_once __DIR__ . '/../includes/config.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';
    $phone    = trim($_POST['phone'] ?? '');
    $address  = trim($_POST['address'] ?? '');
    $budget   = $_POST['budget'] !== '' ? (float)$_POST['budget'] : 0;

    // --- Validation ---
    if ($name === '' || $email === '' || $password === '') {
        $errors[] = "Name, email, and password are required.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }
    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }
    if ($password !== $confirm) {
        $errors[] = "Passwords do not match.";
    }

    // Check if email already exists
    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = "An account with that email already exists.";
        }
    }

    // Insert new user
    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare(
            "INSERT INTO users (name, email, password, phone, address, budget, role)
             VALUES (?, ?, ?, ?, ?, ?, 'user')"
        );
        $stmt->execute([$name, $email, $hashedPassword, $phone, $address, $budget]);
        $success = true;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="auth-shell">
    <div class="auth-side">
        <div class="logo">Travel Planner</div>
        <span class="eyebrow" style="color:#8b5cf6;">Join Travel Planner</span>
        <h2>One account for every trip you'll ever plan.</h2>
        <p>Search destinations, book hotels and transport, and keep every trip on budget — all from one dashboard.</p>
    </div>
    <div class="auth-form-side">
        <div class="auth-card">
            <h2>Create an account</h2>

            <?php if ($success): ?>
                <p class="alert alert-success">
                    Registration successful! You can now
                    <a href="login.php">log in</a>.
                </p>
            <?php else: ?>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-error">
                        <ul style="margin:0; padding-left:18px;">
                            <?php foreach ($errors as $err): ?>
                                <li><?php echo htmlspecialchars($err); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="register.php">
                    <label>Full Name
                        <input type="text" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
                    </label>

                    <label>Email
                        <input type="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                    </label>

                    <label>Password
                        <input type="password" name="password" required>
                    </label>

                    <label>Confirm Password
                        <input type="password" name="confirm_password" required>
                    </label>

                    <label>Phone
                        <input type="text" name="phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                    </label>

                    <label>Address
                        <input type="text" name="address" value="<?php echo htmlspecialchars($_POST['address'] ?? ''); ?>">
                    </label>

                    <label>Starting Travel Budget (optional)
                        <input type="number" step="0.01" name="budget" value="<?php echo htmlspecialchars($_POST['budget'] ?? ''); ?>">
                    </label>

                    <button type="submit">Register</button>
                </form>

                <p class="switch-link">Already have an account? <a href="login.php">Log in here</a>.</p>

            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
