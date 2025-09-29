<?php require_once __DIR__ . '/includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if ($name=='' || $email=='' || $password=='') {
        setFlash('error','Please fill all required fields.');
        redirect('register.php');
    }
    if (!filter_var($email,FILTER_VALIDATE_EMAIL)) {
        setFlash('error','Invalid email.');
        redirect('register.php');
    }
    if ($password !== $password2) {
        setFlash('error','Passwords do not match.');
        redirect('register.php');
    }

    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        setFlash('error','Email already registered.');
        redirect('register.php');
    }

    $hash = password_hash($password,PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO users (name,email,password) VALUES (?,?,?)');
    $stmt->execute([$name,$email,$hash]);

    setFlash('success','Registration successful. Please login.');
    redirect('login.php');
}
?>

<section class="register-header">
  <h2>Create Your Account</h2>
  <p>Join WP Library today and unlock access to thousands of books, resources, and study materials.</p>
</section>

<section class="register-box">
  <form method="post" class="form">
    <label>Name
      <input type="text" name="name" required>
    </label>
    <label>Email
      <input type="email" name="email" required>
    </label>
    <label>Password
      <input type="password" name="password" required>
    </label>
    <label>Confirm Password
      <input type="password" name="password2" required>
    </label>
    <button type="submit" class="btn">Register</button>
  </form>

  <div class="register-links">
    <p>Already have an account? <a href="login.php">Log in here</a></p>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>