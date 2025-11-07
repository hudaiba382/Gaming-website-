<?php
session_start();
include 'db/db.php';

$success = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    if (!$name || !$email || !$subject || !$message) {
        $errors[] = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    } else {
        $stmt = $conn->prepare("INSERT INTO contacts (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $subject, $message);
        $stmt->execute();
        $success = "✅ Your message has been sent successfully!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Contact Us - Free Fire Fans</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Bootstrap & Google Fonts -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(135deg, #111, #222);
            color: #fff;
        }

        .contact-container {
            background-color: #1f1f1f;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.1);
            animation: fadeIn 1s ease-in;
        }

        h2 {
            font-weight: bold;
            margin-bottom: 30px;
        }

        .form-control {
            background-color: #333;
            border: 1px solid #555;
            color: white;
        }

        .form-control:focus {
            background-color: #222;
            border-color: #f0ad4e;
            box-shadow: none;
        }

        .btn-custom {
            background-color: #f0ad4e;
            color: #000;
            font-weight: bold;
        }

        .btn-custom:hover {
            background-color: #d48c00;
        }

        footer {
            background-color: #111;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<!-- Contact Section -->
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8 contact-container">
            <h2 class="text-center"><i class="fas fa-envelope"></i> Contact Us</h2>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <?php foreach ($errors as $e) echo "<div>❌ $e</div>"; ?>
                </div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>

            <form method="POST" novalidate>
                <div class="mb-3">
                    <label><i class="fas fa-user"></i> Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Your Name" required />
                </div>
                <div class="mb-3">
                    <label><i class="fas fa-envelope-open-text"></i> Email</label>
                    <input type="email" name="email" class="form-control" placeholder="you@example.com" required />
                </div>
                <div class="mb-3">
                    <label><i class="fas fa-heading"></i> Subject</label>
                    <input type="text" name="subject" class="form-control" placeholder="Subject" required />
                </div>
                <div class="mb-3">
                    <label><i class="fas fa-comment-dots"></i> Message</label>
                    <textarea name="message" class="form-control" rows="4" placeholder="Write your message..." required></textarea>
                </div>
                <button type="submit" class="btn btn-custom w-100"><i class="fas fa-paper-plane"></i> Send Message</button>
            </form>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="text-white text-center py-3">
    &copy; <?= date("Y") ?> Free Fire Fan Website. All rights reserved.
</footer>

</body>
</html>
