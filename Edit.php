<?php include 'conn.php'; ?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Employee</title>
</head>
<body>
  <h2>Edit Employee</h2>

  <?php
  $id = $_GET['id'];
  $result = $conn->query("SELECT * FROM employee WHERE id=$id");
  $row = $result->fetch_assoc();
  ?>

  <form method="post">
    <label>Name:</label><br>
    <input type="text" name="name" value="<?= $row['name'] ?>" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="<?= $row['email'] ?>" required><br><br>

    <label>Position:</label><br>
    <input type="text" name="position" value="<?= $row['position'] ?>" required><br><br>

    <button type="submit" name="update">Update</button>
  </form>

  <?php
  if (isset($_POST['update'])) {
      $name = $_POST['name'];
      $email = $_POST['email'];
      $position = $_POST['position'];

      $sql = "UPDATE employee SET name='$name', email='$email', position='$position' WHERE id=$id";
      if ($conn->query($sql)) {
          echo "<p>✅ Employee updated successfully!</p>";
      } else {
          echo "<p>❌ Error: " . $conn->error . "</p>";
      }
  }
  ?>
  <br>
  <a href="Index.php">Back to list</a>
</body>
</html>
