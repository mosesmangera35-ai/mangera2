<?php
// process.php - Handles form submission with animated thank-you page

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: contact.html");
    exit;
}

// Sanitize and get form data
$name    = trim($_POST['name']    ?? '');
$email   = trim($_POST['email']   ?? '');
$phone   = trim($_POST['phone']   ?? '');
$message = trim($_POST['message'] ?? '');

// Basic server-side validation
$errors = [];
if (empty($name)) {
    $errors[] = "Name is required.";
}
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "A valid email address is required.";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You - Book Haven</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary:   #3a506b;
            --accent:    #e07a5f;
            --light:     #f8f1e9;
            --dark:      #2d2d2d;
            --success:   #4caf50;
            --shadow:    0 12px 36px rgba(0,0,0,0.12);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: linear-gradient(135deg, var(--light) 0%, #f0e6d9 100%);
            color: var(--dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        nav {
            background: rgba(58, 80, 107, 0.95);
            backdrop-filter: blur(10px);
            padding: 1.2rem 5%;
            width: 100%;
            position: fixed;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }

        nav ul {
            list-style: none;
            display: flex;
            justify-content: center;
            gap: 3rem;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            font-size: 1.05rem;
            position: relative;
            transition: all 0.35s ease;
        }

        nav a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2.5px;
            bottom: -6px;
            left: 50%;
            background: var(--accent);
            transition: all 0.4s cubic-bezier(0.22, 0.61, 0.36, 1);
            transform: translateX(-50%);
        }

        nav a:hover::after {
            width: 80%;
        }

        nav a:hover {
            transform: scale(1.08);
        }

        .thank-you-container {
            max-width: 680px;
            width: 100%;
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow);
            padding: 3rem 2.5rem;
            margin-top: 100px;
            text-align: center;
            opacity: 0;
            transform: translateY(40px);
            animation: fadeInUp 1s forwards 0.5s;
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .icon-check {
            font-size: 5rem;
            color: var(--success);
            margin-bottom: 1.5rem;
            animation: bounceIn 1.2s ease;
        }

        @keyframes bounceIn {
            0%   { transform: scale(0.3); opacity: 0; }
            50%  { transform: scale(1.1); }
            80%  { transform: scale(0.9); }
            100% { transform: scale(1); opacity: 1; }
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .subtitle {
            font-size: 1.3rem;
            color: #555;
            margin-bottom: 2.5rem;
        }

        .details-card {
            background: #f9f9f9;
            border-radius: 12px;
            padding: 2rem;
            margin: 2rem 0;
            text-align: left;
            border: 1px solid #eee;
            opacity: 0;
            animation: fadeInUp 1s forwards 1s;
        }

        .details-card h3 {
            color: var(--primary);
            margin-bottom: 1.2rem;
        }

        .details-card p {
            margin: 0.8rem 0;
            font-size: 1.05rem;
        }

        .back-btn {
            display: inline-block;
            padding: 1rem 2.5rem;
            background: var(--accent);
            color: white;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.15rem;
            border-radius: 50px;
            margin-top: 2rem;
            transition: all 0.4s ease;
            box-shadow: 0 8px 25px rgba(224,122,95,0.3);
        }

        .back-btn:hover {
            background: #d15f4a;
            transform: translateY(-4px);
            box-shadow: 0 14px 40px rgba(224,122,95,0.45);
        }

        footer {
            margin-top: 4rem;
            color: #777;
            font-size: 0.95rem;
            text-align: center;
        }

        footer a {
            color: var(--primary);
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }

        /* Confetti background effect */
        .confetti {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            pointer-events: none;
            z-index: -1;
            overflow: hidden;
        }

        .particle {
            position: absolute;
            width: 10px;
            height: 10px;
            background: var(--accent);
            border-radius: 50%;
            opacity: 0.7;
            animation: fall linear infinite;
        }

        @keyframes fall {
            to {
                transform: translateY(100vh) rotate(720deg);
            }
        }

        @media (max-width: 600px) {
            h1 { font-size: 2.4rem; }
            .thank-you-container { padding: 2rem 1.5rem; margin-top: 90px; }
            nav ul { gap: 1.5rem; flex-wrap: wrap; }
        }
    </style>
</head>
<body>

    <nav>
        <ul>
            <li><a href="index.html">Home</a></li>
            <li><a href="catalog.html">Catalog</a></li>
            <li><a href="contact.html">Contact</a></li>
        </ul>
    </nav>

    <div class="confetti" id="confetti"></div>

    <div class="thank-you-container">
        <div class="icon-check">✓</div>

        <h1>Thank You, <?php echo htmlspecialchars($name); ?>!</h1>
        <p class="subtitle">Your message has been received successfully.</p>

        <div class="details-card">
            <h3>Submitted Details</h3>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
            <?php if (!empty($phone)): ?>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($phone); ?></p>
            <?php endif; ?>
            <?php if (!empty($message)): ?>
                <p><strong>Message:</strong><br><?php echo nl2br(htmlspecialchars($message)); ?></p>
            <?php endif; ?>
        </div>

        <p>We appreciate your interest in Book Haven.<br>Our team will get back to you within 24-48 hours.</p>

        <a href="index.html" class="back-btn">Return to Home</a>
    </div>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Book Haven • All rights reserved</p>
    </footer>

    <!-- Simple confetti particles (CSS-only) -->
    <script>
        const confettiContainer = document.getElementById('confetti');
        for (let i = 0; i < 60; i++) {
            const particle = document.createElement('div');
            particle.className = 'particle';
            particle.style.left = Math.random() * 100 + 'vw';
            particle.style.background = ['#e07a5f', '#3a506b', '#4caf50', '#f1c40f'][Math.floor(Math.random()*4)];
            particle.style.animationDuration = (Math.random() * 3 + 4) + 's';
            particle.style.animationDelay = Math.random() * 2 + 's';
            confettiContainer.appendChild(particle);
        }
    </script>

    <?php
    // If there were validation errors (fallback display)
    if (!empty($errors)) {
        echo '<script>alert("Form errors:\\n' . implode('\\n', $errors) . '");</script>';
        echo '<meta http-equiv="refresh" content="0;url=contact.html">';
    }
    ?>

</body>
</html>