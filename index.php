<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Membership Registration Form</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h2>Membership Registration Form</h2>

    <?php
    // Cek apakah tombol submit ditekan
    if (isset($_POST['register'])) {
        // Ambil data dari form
        $name = $_POST['name'];
        $email = $_POST['email'];
        $studentid = $_POST['studentid'];
        $major = $_POST['major'];
        $reason = $_POST['reason'];

        // Tampilkan hasil pendaftaran
        echo "
        <div class='success-box'>
          <h3>Registration Successful!</h3>
          <p><b>Name:</b> $name</p>
          <p><b>Email:</b> $email</p>
          <p><b>Student ID:</b> $studentid</p>
          <p><b>Major:</b> $major</p>
          <p><b>Reason:</b> $reason</p>
        </div>
        ";
    } else {
    ?>
    <!-- Form Registrasi -->
    <form method="POST" action="">
      <label for="name">Full Name:</label>
      <input type="text" id="name" name="name" placeholder="Enter your full name" required>

      <label for="email">Email:</label>
      <input type="email" id="email" name="email" placeholder="Enter your email" required>

      <label for="studentid">Student ID:</label>
      <input type="text" id="studentid" name="studentid" placeholder="Enter your Student ID" required>

      <label for="major">Major:</label>
      <select id="major" name="major" required>
        <option value="">-- Select Major --</option>
        <option value="Information Systems">Information Systems</option>
        <option value="Computer Science">Computer Science</option>
        <option value="Data Science">Data Science</option>
        <option value="Software Engineering">Software Engineering</option>
      </select>

      <label for="reason">Reason for Joining:</label>
      <textarea id="reason" name="reason" rows="3" placeholder="Tell us why you want to join" required></textarea>

      <button type="submit" name="register">Register</button>
    </form>
    <?php } ?>
  </div>
</body>
</html>
