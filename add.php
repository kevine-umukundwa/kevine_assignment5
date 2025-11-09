<?php include 'conn.php'; ?>

<!DOCTYPE html>
<html>
<head>
  <title>Add Employee</title>
</head>
<body>
  <h2>Add New Employee</h2>
  <form method="post">
    <label>Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Position:</label><br>
    <input type="text" name="position" required><br><br>

    <button type="submit" name="save">Save</button>
  </form>

  <?php
  if (isset($_POST['save'])) {
      $name = $_POST['name'];
      $email = $_POST['email'];
      $position = $_POST['position'];

      $sql = "INSERT INTO employee (name, email, position) VALUES ('$name', '$email', '$position')";
      if ($conn->query($sql)) {
          echo "<p>✅ Employee added successfully!</p>";
      } else {
          echo "<p>❌ Error: " . $conn->error . "</p>";
      }
  }
  ?>
  <br>
  <a href="Index.php">Back to list</a>
</body>
</html>
