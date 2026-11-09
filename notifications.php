
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: auth/login.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];

$pageTitle = 'Notifications';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['csrf_token'];
$successMessage = '';
$errorMessage = '';

// Handle notification actions.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $submittedToken = $_POST['csrf_token'] ?? '';

    if (!hash_equals($csrfToken, $submittedToken)) {
        $errorMessage = 'Invalid request. Please try again.';
    } else {

        $action = $_POST['action'] ?? '';

        if ($action === 'mark_read') {
            $notificationId = (int) ($_POST['notification_id'] ?? 0);

            $stmt = $pdo->prepare(
                "UPDATE notifications
                 SET is_read = 1
                 WHERE notification_id = ? AND user_id = ?"
            );

            $stmt->execute([$notificationId, $userId]);

            $successMessage = 'Notification marked as read.';

        } elseif ($action === 'mark_all_read') {

            $stmt = $pdo->prepare(
                "UPDATE notifications
                 SET is_read = 1
                 WHERE user_id = ? AND is_read = 0"
            );

            $stmt->execute([$userId]);

            $successMessage = 'All notifications marked as read.';
        }
    }
}

// Get the user's notifications.
$stmt = $pdo->prepare(
    "SELECT notification_id, title, message, is_read, created_at
     FROM notifications
     WHERE user_id = ?
     ORDER BY created_at DESC"
);

$stmt->execute([$userId]);
$notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

$unreadCount = 0;

foreach ($notifications as $notification) {
    if ((int) $notification['is_read'] === 0) {
        $unreadCount++;
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<style>
.notifications-container {
    max-width: 900px;
    margin: 50px auto;
    padding: 20px;
}

.notifications-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 25px;
}

.notifications-heading h1 {
    margin: 0;
    color: #222;
}

.notifications-heading p {
    color: #666;
    margin-top: 8px;
}

.notification-card {
    background: #fff;
    border: 1px solid #e5e5e5;
    border-left: 5px solid #ccc;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 15px;
}

.notification-card.unread {
    border-left-color: #8b0a50;
    background: #fff8fb;
}

.notification-card h3 {
    margin: 0 0 10px;
    color: #222;
}

.notification-card p {
    color: #555;
    line-height: 1.6;
}

.notification-date {
    color: #888;
    font-size: 13px;
    margin-top: 12px;
}

.notification-actions {
    margin-top: 15px;
}

.notification-button {
    background: #8b0a50;
    color: white;
    border: none;
    padding: 10px 16px;
    border-radius: 6px;
    cursor: pointer;
}

.notification-button:hover {
    background: #65063a;
}

.notification-status {
    color: #777;
    font-size: 13px;
    font-weight: bold;
}

.empty-notifications {
    background: #f8f8f8;
    padding: 35px;
    text-align: center;
    border-radius: 10px;
    color: #666;
}

.notification-message {
    padding: 12px;
    border-radius: 6px;
    margin-bottom: 20px;
}

.notification-success {
    background: #e8f5e9;
    color: #256029;
}

.notification-error {
    background: #ffebee;
    color: #b71c1c;
}
</style>

<main class="notifications-container">

    <div class="notifications-heading">
        <div>
            <h1>Notifications</h1>
            <p>
                You have <?= $unreadCount ?> unread notification(s).
            </p>
        </div>

        <?php if ($unreadCount > 0): ?>
            <form method="POST">
                <input type="hidden" name="csrf_token"
                       value="<?= htmlspecialchars($csrfToken) ?>">

                <input type="hidden" name="action"
                       value="mark_all_read">

                <button type="submit" class="notification-button">
                    Mark All as Read
                </button>
            </form>
        <?php endif; ?>
    </div>

    <?php if ($successMessage): ?>
        <div class="notification-message notification-success">
            <?= htmlspecialchars($successMessage) ?>
        </div>
    <?php endif; ?>

    <?php if ($errorMessage): ?>
        <div class="notification-message notification-error">
            <?= htmlspecialchars($errorMessage) ?>
        </div>
    <?php endif; ?>

    <?php if (empty($notifications)): ?>

        <div class="empty-notifications">
            <h3>No notifications yet</h3>
            <p>We'll let you know when there is something important.</p>
        </div>

    <?php else: ?>

        <?php foreach ($notifications as $notification): ?>

            <div class="notification-card
                <?= (int) $notification['is_read'] === 0 ? 'unread' : '' ?>">

                <h3>
                    <?= htmlspecialchars($notification['title']) ?>
                </h3>

                <p>
                    <?= nl2br(htmlspecialchars($notification['message'])) ?>
                </p>

                <div class="notification-date">
                    <?= htmlspecialchars($notification['created_at']) ?>
                </div>

                <div class="notification-actions">

                    <?php if ((int) $notification['is_read'] === 0): ?>

                        <form method="POST">
                            <input type="hidden" name="csrf_token"
                                   value="<?= htmlspecialchars($csrfToken) ?>">

                            <input type="hidden" name="action"
                                   value="mark_read">

                            <input type="hidden" name="notification_id"
                                   value="<?= (int) $notification['notification_id'] ?>">

                            <button type="submit" class="notification-button">
                                Mark as Read
                            </button>
                        </form>

                    <?php else: ?>

                        <span class="notification-status">
                            READ
                        </span>

                    <?php endif; ?>

                </div>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
