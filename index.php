<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1"/>

  <title>Crescent University Portal</title>
  <!-- external CSS -->
  <link rel="stylesheet" href="css/style.css" />
  <link rel="shortcut icon" href="assets/crescent_logo.png" type="image/x-icon">
</head>
<body>

  <!-- HEADER -->
  <header class="site-header">
    <div class="container">
      <div class="brand">
        <img src="assets/crescent_logo.png" alt="Crescent University Logo" class="logo" />
        <div class="univ-name">
          <h1>Crescent University</h1>
          <p>Abeokuta (CUAB)</p>
        </div>
      </div>
      <nav class="top-nav">
        <a href="apply.php" class="btn btn-apply">Register Now</a>
      </nav>
    </div>
  </header>

  <!-- MAIN INTRO SECTION -->
  <main class="intro-page">
    <div class="container grid-intro">

      <!-- LEFT: Important Notice / Info -->
      <section class="intro-info">
        <h2>Important Notice</h2>
        <p>It’s okay to be smart. Experience the simplicity of studying with us, everywhere you go!</p>
        <h3>Prospective Students</h3>
        <ol>
          <li>Click “Apply Now” at the top right.</li>
          <li>Fill in your application form & payment.</li>
          <li>Confirm your email via the link we send you.</li>
          <li>Log in with your application number & password.</li>
          <li>Make your school fees payment.</li>
          <li>Print your Application Form (editing after submission attracts a fee).</li>
        </ol>
        <div class="contact-info">
          <p><strong>For further Information</strong></p>
          <ul>
            <li>Admission Office: 08038362771</li>
            <li>ICT: 07066357686, 08030480860</li>
          </ul>
        </div>
      </section>

      <!-- CENTER: Phone Mockup -->
      <section class="intro-image">
        <img src="assets/iphoneview.jpg" alt="Mobile portal preview" />
      </section>

      <!-- RIGHT: Sign-In Form -->
      <section class="intro-login">
        <div class="login-box">
          <h2>Sign In</h2>
          <form action="login.php" method="post">
            <label for="username">Matric NUmber</label>
            <input
              type="text"
              id="username"
              name="matric"
              placeholder="Application No. / Matric No."
              required
            />

            <label for="password">Password</label>
            <input
              type="password"
              id="password"
              name="password"
              placeholder="••••••••"
              required
            />

            <div class="form-links">
              <a href="forgot.php">Forgot Password?</a>
              <a href="verify.php">Verify Studentship</a>
            </div>

            <button type="submit" class="btn btn-signin">Sign In</button>
          </form>
        </div>
      </section>

    </div>
  </main>

  <!-- FOOTER -->
  <footer class="site-footer">
    <div class="container">
      <p>© <span id="year"></span> Crescent University, Abeokuta – cuab.edu.ng</p>
      <a href="clearance.pdf" class="footer-link">Download Final Year Clearance Form</a>
    </div>
  </footer>

  <!-- external JavaScript -->
  <script src="js/script.js"></script>
</body>
</html>
