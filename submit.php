<?php
require_once __DIR__ . '/../includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}
$userId = $_SESSION['user_id'];
$bookingId = (int)($_GET['booking_id'] ?? $_POST['booking_id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM bookings WHERE booking_id = ? AND user_id = ?");
$stmt->execute([$bookingId, $userId]);
$booking = $stmt->fetch();

if (!$booking) {
    header("Location: ../bookings/history.php");
    exit;
}

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rating  = (int)($_POST['rating'] ?? 0);
    $comment = trim($_POST['comment'] ?? '');

    if ($rating < 1 || $rating > 5) {
        $errors[] = "Please choose a rating between 1 and 5.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO feedback (user_id, booking_id, rating, comment) VALUES (?, ?, ?, ?)");
        $stmt->execute([$userId, $bookingId, $rating, $comment]);
        $success = true;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="site-main">

<span class="eyebrow">We'd Love to Hear From You</span>
<h2 style="margin-bottom:20px;">Leave Feedback</h2>

<?php if ($success): ?>
    <p class="alert alert-success">Thanks for your feedback! <a href="../bookings/history.php">Back to My Bookings</a>.</p>
<?php else: ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <ul style="margin:0; padding-left:18px;">
                <?php foreach ($errors as $err): ?><li><?php echo htmlspecialchars($err); ?></li><?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="submit.php?booking_id=<?php echo $bookingId; ?>">
        <input type="hidden" name="booking_id" value="<?php echo $bookingId; ?>">

        <label>Rating
            <select name="rating" required>
                <option value="">Select a rating</option>
                <option value="5">★★★★★ Excellent</option>
                <option value="4">★★★★ Good</option>
                <option value="3">★★★ Average</option>
                <option value="2">★★ Poor</option>
                <option value="1">★ Very Poor</option>
            </select>
        </label>

        <label>Comments
            <textarea name="comment" rows="4" placeholder="Tell us about your experience..."></textarea>
        </label>

        <button type="submit">Submit Feedback</button>
    </form>

<?php endif; ?>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
