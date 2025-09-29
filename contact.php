<?php require_once __DIR__ . '/includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name=='' || $email=='' || $subject=='' || $message=='') {
        setFlash('error','Please fill all fields.');
        redirect('contact.php');
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        setFlash('error','Invalid email');
        redirect('contact.php');
    }

    // If user logged in, associate message with user_id, else user_id = NULL (store 0)
    $uid = $_SESSION['user_id'] ?? 0;
    $stmt = $pdo->prepare('INSERT INTO messages (user_id, subject, message) VALUES (?, ?, ?)');
    $stmt->execute([$uid, $subject, "From: $name ($email)\n\n" . $message]);

    setFlash('success','Message sent. Thank you.');
    redirect('contact.php');
}
?>
<section class="contact-header">
  <h2>Contact Us</h2>
  <p>We’d love to hear from you! Whether you have questions about our library, 
     suggestions for improvement, or need technical support, feel free to reach out.</p>
</section>

<section class="contact-info">
  <div class="info-box">
    <h3>Address</h3>
    <p>WP Library HQ<br>123 Knowledge Street<br>Melbourne, VIC 3000</p>
  </div>
  <div class="info-box">
    <h3> Email</h3>
    <p>support@wplibrary.com</p>
  </div>
  <div class="info-box">
    <h3> Phone</h3>
    <p>+61 400 123 456</p>
  </div>
</section>

<section class="contact-form">
  <h3>Send us a message</h3>
  <form method="post" class="form">
    <label>Name
      <input type="text" name="name" required>
    </label>
    <label>Email
      <input type="email" name="email" required>
    </label>
    <label>Subject
      <input type="text" name="subject" required>
    </label>
    <label>Message
      <textarea name="message" rows="5" required></textarea>
    </label>
    <button type="submit" class="btn">Send Message</button>
  </form>
</section>



<?php require_once __DIR__ . '/includes/footer.php'; ?>