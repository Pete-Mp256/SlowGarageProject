<?php
require_once 'includes/auth.php';
require_once 'includes/db_connect.php';
require_login();

$user_id   = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// ---- Pull one-time booking feedback from session (set by book_appointment.php) ----
$booking_errors  = $_SESSION['booking_errors']  ?? [];
$booking_success = $_SESSION['booking_success'] ?? '';
$old = $_SESSION['old_booking'] ?? [];
unset($_SESSION['booking_errors'], $_SESSION['booking_success'], $_SESSION['old_booking']);

// ---- DATA RETRIEVAL: fetch this user's appointments, most recent first ----
$stmt = $conn->prepare(
    "SELECT id, car_make, car_model, plate_number, service_type, preferred_date, preferred_time, status, created_at
     FROM appointments WHERE user_id = ? ORDER BY preferred_date DESC, preferred_time DESC"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$appointments = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// ---- Quick stats from the retrieved data ----
$total_count     = count($appointments);
$pending_count   = count(array_filter($appointments, fn($a) => $a['status'] === 'Pending'));
$completed_count = count(array_filter($appointments, fn($a) => $a['status'] === 'Completed'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard — TORQUE Garage</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="topbar">
    <div class="logo">TOR<span>QUE</span></div>
    <div class="topbar-right">
        <div class="topbar-user">Signed in as <strong><?= htmlspecialchars($user_name) ?></strong></div>
        <a href="logout.php" class="btn btn-danger">Log Out</a>
    </div>
</header>

<main class="shell">

    <div class="page-head">
        <div>
            <p class="eyebrow">Customer Dashboard</p>
            <h1>Hey, <?= htmlspecialchars(explode(' ', $user_name)[0]) ?> 👋</h1>
        </div>
    </div>

    <section class="stats-row">
        <div class="stat-card">
            <div class="num"><?= $total_count ?></div>
            <div class="label">Total Bookings</div>
        </div>
        <div class="stat-card">
            <div class="num"><?= $pending_count ?></div>
            <div class="label">Pending</div>
        </div>
        <div class="stat-card">
            <div class="num"><?= $completed_count ?></div>
            <div class="label">Completed</div>
        </div>
    </section>

    <div class="dash-grid" id="book">

        <section class="panel booking-panel">
            <p class="eyebrow">New Booking</p>
            <h2>Book a Service Appointment</h2>
            <p class="panel-sub">Tell us about your car and the service you need — we'll confirm your slot shortly.</p>

            <?php if ($booking_success): ?>
                <div class="alert alert-success">✓ <?= htmlspecialchars($booking_success) ?></div>
            <?php endif; ?>
            <?php if (!empty($booking_errors)): ?>
                <div class="alert alert-error">⚠ <?= htmlspecialchars(implode(" ", $booking_errors)) ?></div>
            <?php endif; ?>

            <form id="bookingForm" action="book_appointment.php" method="POST" novalidate>
                <div class="field-row">
                    <div class="field" id="field-car_make">
                        <label for="car_make">Car Make</label>
                        <input type="text" id="car_make" name="car_make" placeholder="e.g. Toyota" value="<?= htmlspecialchars($old['car_make'] ?? '') ?>">
                        <span class="error-msg"></span>
                    </div>
                    <div class="field" id="field-car_model">
                        <label for="car_model">Car Model</label>
                        <input type="text" id="car_model" name="car_model" placeholder="e.g. Axio" value="<?= htmlspecialchars($old['car_model'] ?? '') ?>">
                        <span class="error-msg"></span>
                    </div>
                </div>

                <div class="field" id="field-plate_number">
                    <label for="plate_number">Number Plate</label>
                    <input type="text" id="plate_number" name="plate_number" placeholder="e.g. KDA 123A" value="<?= htmlspecialchars($old['plate_number'] ?? '') ?>">
                    <span class="error-msg"></span>
                </div>

                <div class="field" id="field-service_type">
                    <label for="service_type">Service Type</label>
                    <select id="service_type" name="service_type">
                        <option value="">Select a service…</option>
                        <option>Oil Change</option>
                        <option>Brake Service</option>
                        <option>Engine Diagnostics</option>
                        <option>Tyre Replacement</option>
                        <option>Wheel Alignment</option>
                        <option>Full Service</option>
                        <option>Bodywork & Paint</option>
                        <option>Battery Replacement</option>
                    </select>
                    <span class="error-msg"></span>
                </div>

                <div class="field-row">
                    <div class="field" id="field-preferred_date">
                        <label for="preferred_date">Preferred Date</label>
                        <input type="date" id="preferred_date" name="preferred_date">
                        <span class="error-msg"></span>
                    </div>
                    <div class="field" id="field-preferred_time">
                        <label for="preferred_time">Preferred Time</label>
                        <input type="time" id="preferred_time" name="preferred_time">
                        <span class="error-msg"></span>
                    </div>
                </div>

                <div class="field" id="field-notes">
                    <label for="notes">Additional Notes <span style="color:var(--muted); text-transform:none; font-weight:400;">(optional)</span></label>
                    <textarea id="notes" name="notes" placeholder="Anything the mechanic should know?" maxlength="255"></textarea>
                    <span class="error-msg" id="notes-counter" style="color:var(--muted);">0 / 255</span>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Book Appointment</button>
            </form>
        </section>

        <aside class="panel services-panel">
            <p class="eyebrow">Our Services</p>
            <h2>What We Offer</h2>
            <p class="panel-sub">Approximate turnaround per service.</p>
            <ul class="service-list">
                <li>Oil Change <span class="tag">~45 min</span></li>
                <li>Brake Service <span class="tag">~1.5 hrs</span></li>
                <li>Engine Diagnostics <span class="tag">~1 hr</span></li>
                <li>Tyre Replacement <span class="tag">~30 min</span></li>
                <li>Wheel Alignment <span class="tag">~1 hr</span></li>
                <li>Full Service <span class="tag">~3 hrs</span></li>
                <li>Bodywork & Paint <span class="tag">1–3 days</span></li>
                <li>Battery Replacement <span class="tag">~20 min</span></li>
            </ul>
        </aside>
    </div>

    <!-- ================= DATA DISPLAY: retrieved appointments ================= -->
    <section class="tickets-section">
        <div class="page-head">
            <div>
                <p class="eyebrow">Service History</p>
                <h1 style="font-size:1.6rem;">Your Appointments</h1>
            </div>
        </div>

        <?php if (empty($appointments)): ?>
            <div class="empty-state">
                <h3>No appointments yet</h3>
                <p>Book your first service above and it will show up here as a ticket.</p>
            </div>
        <?php else: ?>
            <div class="tickets-grid">
                <?php foreach ($appointments as $a): ?>
                    <?php $statusClass = str_replace(' ', '-', $a['status']); ?>
                    <div class="ticket">
                        <div class="ticket-head">
                            <span class="car"><?= htmlspecialchars($a['car_make'] . ' ' . $a['car_model']) ?></span>
                            <span class="ticket-id">#TQ-<?= str_pad($a['id'], 4, '0', STR_PAD_LEFT) ?></span>
                        </div>
                        <div class="ticket-perf"></div>
                        <div class="ticket-body">
                            <div class="ticket-row"><span class="k">Plate</span><span><?= htmlspecialchars($a['plate_number']) ?></span></div>
                            <div class="ticket-row"><span class="k">Service</span><span><?= htmlspecialchars($a['service_type']) ?></span></div>
                            <div class="ticket-row"><span class="k">Date</span><span><?= date('d M Y', strtotime($a['preferred_date'])) ?></span></div>
                            <div class="ticket-row"><span class="k">Time</span><span><?= date('h:i A', strtotime($a['preferred_time'])) ?></span></div>
                            <div class="ticket-row" style="margin-top:8px;">
                                <span class="k">Status</span>
                                <span class="status-badge status-<?= htmlspecialchars($statusClass) ?>"><?= htmlspecialchars($a['status']) ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

</main>

<div id="toast"></div>
<script src="js/script.js"></script>
</body>
</html>
