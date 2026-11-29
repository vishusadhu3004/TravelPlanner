<?php
// ============================================================
// Shared helper for creating a booking + redirecting to payment.
// Include after config.php on any page that lets a user book
// a Hotel, Transport, LocalTravel, or TourPackage item.
// ============================================================

/**
 * Insert a new booking row and send the user to the payment page.
 * $type must be one of: Hotel, Transport, LocalTravel, TourPackage
 * $amount should be the TOTAL for all persons (i.e. already multiplied).
 * $numPersons is stored on the booking for the bill / itemised receipt.
 */
function createBookingAndRedirect(PDO $pdo, int $userId, string $type, int $referenceId, float $amount, string $redirectPrefix = '../../', int $numPersons = 1): void
{
    $numPersons = max(1, $numPersons);

    // Guard against a stale session pointing at a user row that no
    // longer exists (e.g. the database was reset after login).
    $check = $pdo->prepare("SELECT user_id FROM users WHERE user_id = ?");
    $check->execute([$userId]);
    if (!$check->fetch()) {
        session_unset();
        header("Location: {$redirectPrefix}auth/login.php?expired=1");
        exit;
    }

    $stmt = $pdo->prepare(
        "INSERT INTO bookings (user_id, booking_type, reference_id, num_persons, total_amount, payment_status, booking_status)
         VALUES (?, ?, ?, ?, ?, 'Pending', 'Confirmed')"
    );
    $stmt->execute([$userId, $type, $referenceId, $numPersons, $amount]);
    $bookingId = $pdo->lastInsertId();

    header("Location: {$redirectPrefix}payments/pay.php?booking_id=$bookingId");
    exit;
}
