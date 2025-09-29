<?php require_once __DIR__ . '/includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    if ($email == '') {
        setFlash('error','Please provide your email.');
        redirect('forgot_password.php');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        setFlash('error','Invalid email format.');
        redirect('forgot_password.php');
    }

    // TODO: Add your password reset email logic here
    // e.g. generate token, send email with reset link

    setFlash('success','If an account with that email exists, you will receive a password reset link.');
    redirect('forgot_password.php');
}
?>

<section class="forgot-page">
  <div class="forgot-container">
    <h2>Forgot Your Password?</h2>
    <p class="subtitle">Enter your registered email address and we’ll send you a link to reset your password.</p>

    <form method="post" class="form">
      <label>Email Address
        <input type="email" name="email" placeholder="Enter your email" required>
      </label>
      <button type="submit" class="btn">Send Reset Link</button>
    </form>

    <div class="forgot-links">
      <p>Remembered your password? <a href="login.php">Log in here</a></p>
      <p>Don’t have an account? <a href="register.php">Create one</a></p>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>