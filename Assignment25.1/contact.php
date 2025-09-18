<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Initialize variables
$name = $email = $subject = $message = '';
$errors = [];

// Database connection
$pdo = getConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $subject = htmlspecialchars(trim($_POST['subject']));
    $message = htmlspecialchars(trim($_POST['message']));

    // Validate inputs
    if (empty($name)) $errors[] = "Name is required.";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required.";
    if (empty($subject)) $errors[] = "Subject is required.";
    if (empty($message)) $errors[] = "Message cannot be empty.";

    // Save to database if no errors
    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$name, $email, $subject, $message])) {
            $_SESSION['success_message'] = "Thank you! Your message has been saved.";
            // Redirect to the same page to prevent form resubmission
            header("Location: contact.php");
            exit();
        } else {
            $errors[] = "Failed to save message. Please try again.";
        }
    }
}
?>

<!-- Minimal Header -->
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us - NewsHub</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
.contact-form { max-width: 600px; margin: 50px auto; }
.contact-form input, .contact-form textarea { width: 100%; padding: 10px; margin-bottom: 15px; border-radius: 5px; border: 1px solid #ccc; }
.contact-form button { padding: 10px 20px; border: none; background-color: #007BFF; color: #fff; border-radius: 5px; cursor: pointer; }
.contact-form .error { color: red; margin-bottom: 15px; }
.contact-form .success { color: green; margin-bottom: 15px; }
header, footer { text-align: center; padding: 20px; background-color: #f4f4f4; }
</style>
</head>
<body>
<header>
    <h1><a href="index.php">NewsHub</a></h1>
</header>

<div class="contact-form">
    <h1>Contact Us</h1>

    <!-- Display Errors -->
    <?php if (!empty($errors)): ?>
        <div class="error">
            <?php foreach ($errors as $error) echo "<p>$error</p>"; ?>
        </div>
    <?php endif; ?>

    <!-- Display Success Message -->
    <?php
    if (isset($_SESSION['success_message'])) {
        echo '<div class="success">'.$_SESSION['success_message'].'</div>';
        unset($_SESSION['success_message']); // Clear after showing
    }
    ?>

    <form method="POST" action="">
        <input type="text" name="name" placeholder="Your Name" value="<?php echo htmlspecialchars($name); ?>" required>
        <input type="email" name="email" placeholder="Your Email" value="<?php echo htmlspecialchars($email); ?>" required>
        <input type="text" name="subject" placeholder="Subject" value="<?php echo htmlspecialchars($subject); ?>" required>
        <textarea name="message" rows="6" placeholder="Your Message" required><?php echo htmlspecialchars($message); ?></textarea>
        <button type="submit">Send Message</button>
    </form>
</div>

<footer>
    <p>&copy; <?php echo date('Y'); ?> NewsHub. All rights reserved.</p>
</footer>
</body>
</html>
