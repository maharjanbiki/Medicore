<?php
session_start();
require_once 'config/db.php';

$doctors = [];
try {
    $doctorStmt = $pdo->query("SELECT d.id, u.full_name, d.specialization FROM doctors d INNER JOIN users u ON u.id = d.user_id WHERE u.role = 'doctor' ORDER BY u.full_name");
    $doctors = $doctorStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $doctors = [];
}

$appointmentSuccess = $_SESSION['appointment_success'] ?? '';
$appointmentError = $_SESSION['appointment_error'] ?? '';
unset($_SESSION['appointment_success'], $_SESSION['appointment_error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCore</title>
    <link rel="stylesheet" href="./assets/css/style.css?v=20260825">
</head>
<body class="landing-page">
<header class="site-header">
    <a href="home.php" class="brand-logo"><span class="brand-mark">M</span><span>MediCore</span></a>
    <nav class="main-nav">
        <a href="#home">Home</a><a href="#features">Features</a><a href="#about">About</a><a href="#contact">Contact</a>
    </nav>
    <a href="login.php" class="nav-login">Log In</a>
</header>

<main>
    <section id="home" class="hero-section">
        <div class="hero-inner">
            <div class="hero-copy">
                <div class="trust-badge"><span></span> Trusted by 200+ clinics &amp; hospitals</div>
                <h1>Simplify Your <strong>Hospital</strong><br>Management Today</h1>
                <p>MediCore brings patients, doctors, billing, and medicines under one roof — simple, fast, and reliable.</p>
                <div class="hero-actions"><a class="primary-btn" href="#appointment">Get Started</a><a class="secondary-btn" href="#features">Learn More</a></div>
                <div class="hero-stats"><div><b>2,400+</b><small>Patients Managed</small></div><div><b>120+</b><small>Doctors</small></div><div><b>98%</b><small>Satisfaction</small></div></div>
            </div>
            <div class="hero-image-wrap">
                <div class="hospital-illustration"><div class="cross">+</div><div class="building"><span></span><span></span><span></span><span></span><span></span><span></span></div><div class="desk"></div></div>
            </div>
        </div>
    </section>

    <section id="features" class="features-section">
        <div class="section-heading"><h2>Everything You Need</h2><p>All essential hospital management tools in one place.</p></div>
        <div class="feature-grid">
            <article class="feature-card"><div class="feature-icon">♙</div><h3>Add Patients</h3><p>Register new patients quickly with full medical history, contact details, and insurance info.</p></article>
            <article class="feature-card"><div class="feature-icon">♧</div><h3>Manage Patients</h3><p>View, update, and track all patient records from one centralized dashboard.</p></article>
            <article class="feature-card"><div class="feature-icon">▣</div><h3>Billing &amp; Invoices</h3><p>Create, view, and manage patient bills with itemized treatment and medicine costs.</p></article>
            <article class="feature-card"><div class="feature-icon">⌕</div><h3>Medicine Inventory</h3><p>Add and manage medicines, track stock levels, and link to prescriptions.</p></article>
            <article class="feature-card"><div class="feature-icon">▣</div><h3>Appointments</h3><p>Schedule and manage doctor appointments with real-time availability.</p></article>
            <article class="feature-card"><div class="feature-icon">▤</div><h3>Reports &amp; Analytics</h3><p>Generate reports on patient visits, billing, and medicine usage.</p></article>
        </div>
    </section>

    <section id="appointment" class="appointment-section">
        <div class="appointment-inner">
            <div class="appointment-intro">
                <div class="appointment-badge"><span>▣</span> Book an Appointment</div>
                <h2>Schedule a Visit With Your <strong>Doctor</strong></h2>
                <p>Choose your preferred doctor, pick a date and time, and confirm your appointment — all in just a few steps.</p>
                <ol class="appointment-steps">
                    <li><span>1</span><div><b>Select a doctor or department</b></div></li>
                    <li><span>2</span><div><b>Choose an available date &amp; time slot</b></div></li>
                    <li><span>3</span><div><b>Fill in your details and confirm</b></div></li>
                </ol>
            </div>

            <div class="appointment-form-card">
                <h3>Book Appointment</h3>
                <?php if ($appointmentSuccess): ?>
                    <div class="appointment-message success"><?= htmlspecialchars($appointmentSuccess) ?></div>
                <?php endif; ?>
                <?php if ($appointmentError): ?>
                    <div class="appointment-message error"><?= htmlspecialchars($appointmentError) ?></div>
                <?php endif; ?>
                <form class="appointment-form" action="appointment_submit.php" method="post">
                    <div class="form-row two-columns">
                        <div class="form-field">
                            <label for="full-name">Full Name</label>
                            <input id="full-name" name="full_name" type="text" placeholder="Enter your full name" required>
                        </div>
                        <div class="form-field">
                            <label for="phone">Phone Number</label>
                            <input id="phone" name="phone" type="tel" placeholder="Enter phone number" required>
                        </div>
                    </div>

                    <div class="form-field">
                        <label for="department">Select Department</label>
                        <select id="department" name="department" required>
                            <option value="">Select department</option>
                            <option>General Medicine</option>
                            <option>Cardiology</option>
                            <option>Orthopedics</option>
                            <option>Pediatrics</option>
                        </select>
                    </div>

                    <div class="form-field">
                        <label for="doctor">Preferred Doctor</label>
                        <select id="doctor" name="doctor_id">
                            <option value="">Choose a doctor</option>
                            <?php foreach ($doctors as $doctor): ?>
                                <option value="<?= (int)$doctor['id'] ?>">
                                    <?= htmlspecialchars($doctor['full_name']) ?><?= $doctor['specialization'] ? ' — ' . htmlspecialchars($doctor['specialization']) : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-row two-columns">
                        <div class="form-field">
                            <label for="date">Preferred Date</label>
                            <input id="date" name="appointment_date" type="date" required>
                        </div>
                        <div class="form-field">
                            <label for="time">Time Slot</label>
                            <select id="time" name="appointment_time" required>
                                <option value="">Select time</option>
                                <option>09:00 AM</option>
                                <option>10:00 AM</option>
                                <option>11:00 AM</option>
                                <option>02:00 PM</option>
                                <option>03:00 PM</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-field">
                        <label for="reason">Reason for Visit</label>
                        <textarea id="reason" name="reason" rows="3" placeholder="Briefly describe your symptoms or reason..."></textarea>
                    </div>

                    <button class="confirm-appointment" type="submit">Confirm Appointment</button>
                </form>
            </div>
        </div>
    </section>

</main>

<footer id="contact" class="site-footer">
    <div class="footer-brand"><span class="brand-mark">M</span><b>MediCore</b></div>
    <p>© 2024 MediCore. All rights reserved.</p>
    <div class="footer-links"><a href="#about">Privacy Policy</a><a href="#about">Terms of Service</a><a href="#contact">Support</a></div>
</footer>
</body>
</html>
