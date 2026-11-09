
<?php
session_start();

require_once __DIR__ . '/config/db.php';

// Only logged-in parents can browse nannies.
if (!isset($_SESSION['user_id'])) {
    header('Location: auth/login.php');
    exit;
}

if (($_SESSION['role'] ?? '') !== 'parent') {
    header('Location: index.php');
    exit;
}

$pageTitle = 'Find a Nanny';

try {
    $stmt = $pdo->prepare(
        "SELECT
            np.nanny_id,
            np.bio,
            np.hourly_rate,
            np.years_experience,
            np.suburb,
            np.city,
            np.province,
            np.availability,
            np.profile_photo,
            np.verification_status,
            u.full_name
         FROM nanny_profiles np
         INNER JOIN users u ON u.user_id = np.user_id
         WHERE np.verification_status = 'verified'
           AND u.role = 'nanny'
           AND u.account_status = 'active'
         ORDER BY u.full_name ASC"
    );

    $stmt->execute();
    $nannies = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log('Browse nannies error: ' . $e->getMessage());
    $nannies = [];
    $loadError = true;
}

require_once __DIR__ . '/includes/header.php';
?>

<style>
.nannies-page {
    max-width: 1150px;
    margin: 40px auto;
    padding: 0 20px 55px;
    color: #111;
}

.nannies-heading {
    margin-bottom: 30px;
}

.nannies-heading h1 {
    margin-bottom: 10px;
    color: #762747;
    font-size: 34px;
}

.nannies-heading p {
    color: #444;
    line-height: 1.7;
}

.nannies-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 24px;
}

.nanny-card {
    display: flex;
    flex-direction: column;
    padding: 24px;
    background: #fff;
    border: 1px solid #e7e1e4;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.04);
}

.nanny-card h2 {
    margin: 0 0 8px;
    color: #762747;
    font-size: 22px;
}

.nanny-location {
    margin-bottom: 15px;
    color: #555;
    font-size: 14px;
}

.nanny-rate {
    margin: 8px 0;
    font-size: 19px;
    font-weight: 700;
}

.nanny-details {
    margin: 8px 0;
    line-height: 1.6;
    color: #333;
    overflow-wrap: anywhere;
}

.nanny-bio {
    margin-top: 12px;
    line-height: 1.7;
    color: #444;
    white-space: pre-line;
    overflow-wrap: anywhere;
}

.nanny-availability {
    margin-top: 12px;
    padding: 12px;
    border-radius: 7px;
    background: #f8eaf0;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

.nanny-booking-link {
    display: inline-block;
    margin-top: auto;
    padding: 12px 18px;
    border-radius: 7px;
    background: #762747;
    color: #fff;
    text-align: center;
    text-decoration: none;
    font-weight: 700;
}

.nanny-booking-link:hover {
    background: #542039;
}

.nannies-message {
    padding: 22px;
    border: 1px solid #e7e1e4;
    border-radius: 10px;
    background: #fff;
    line-height: 1.7;
}

.nannies-back {
    display: inline-block;
    margin-top: 28px;
    color: #762747;
    font-weight: 600;
    text-decoration: none;
}

@media (max-width: 900px) {
    .nannies-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 600px) {
    .nannies-grid {
        grid-template-columns: 1fr;
    }

    .nannies-heading h1 {
        font-size: 28px;
    }

    .nanny-card {
        padding: 20px;
    }
}
</style>

<main class="nannies-page">

    <section class="nannies-heading">
        <h1>Find a Nanny</h1>
        <p>
            Discover childcare professionals, learn about their experience,
            and explore their availability before arranging a booking.
        </p>
    </section>

    <?php if (!empty($loadError)): ?>

        <div class="nannies-message">
            We couldn't load the nanny listings right now.
            Please try again later.
        </div>

    <?php elseif (empty($nannies)): ?>

        <div class="nannies-message">
            <h2>No verified nannies available yet</h2>
            <p>
                There are currently no verified nanny profiles available to display.
                Nannies must complete their profiles and have their accounts verified
                before appearing in this listing.
            </p>
        </div>

    <?php else: ?>

        <section class="nannies-grid">

            <?php foreach ($nannies as $nanny): ?>

                <article class="nanny-card">

                    <h2>
                        <?= htmlspecialchars(
                            $nanny['full_name'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </h2>

                    <p class="nanny-location">
                        <?php
                        $location = array_filter([
                            $nanny['suburb'] ?? '',
                            $nanny['city'] ?? '',
                            $nanny['province'] ?? ''
                        ], fn($part) => trim((string) $part) !== '');
                        ?>

                        <?= $location
                            ? htmlspecialchars(
                                implode(', ', $location),
                                ENT_QUOTES,
                                'UTF-8'
                            )
                            : 'Location not provided' ?>
                    </p>

                    <p class="nanny-rate">
                        R<?= number_format(
                            (float) $nanny['hourly_rate'],
                            2
                        ) ?> per hour
                    </p>

                    <p class="nanny-details">
                        <strong>Experience:</strong>
                        <?= (int) $nanny['years_experience'] ?>
                        <?= (int) $nanny['years_experience'] === 1
                            ? 'year'
                            : 'years' ?>
                    </p>

                    <p class="nanny-bio">
                        <strong>About:</strong><br>

                        <?= htmlspecialchars(
                            trim($nanny['bio'] ?? '') !== ''
                                ? $nanny['bio']
                                : 'This nanny has not added a biography yet.',
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </p>

                    <div class="nanny-availability">
                        <strong>Availability:</strong><br>

                        <?= htmlspecialchars(
                            trim($nanny['availability'] ?? '') !== ''
                                ? $nanny['availability']
                                : 'Availability not provided.',
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </div>

                    <p class="nanny-details">
                        <strong>Profile status:</strong> Verified
                    </p>

                    <a
                        class="nanny-booking-link"
                        href="parent/book.php?nanny_id=<?= (int) $nanny['nanny_id'] ?>"
                    >
                        Request a Booking
                    </a>

                </article>

            <?php endforeach; ?>

        </section>

    <?php endif; ?>

    <a class="nannies-back" href="parent/dashboard.php">
        &larr; Back to Parent Dashboard
    </a>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
