<?php include 'conn.php'; ?>

<!DOCTYPE html>
<html>
<head>
  <title>Employee CRUD</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>Employee List</h2>
  <a href="add.php">➕ Add New Employee</a>
  <br><br>

  <table border="1" cellpadding="8">
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Email</th>
      <th>Position</th>
      <th>Action</th>
    </tr>

    <?php
    $result = $conn->query("SELECT * FROM employee ORDER BY id DESC");
    while ($row = $result->fetch_assoc()):
    ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td><?= htmlspecialchars($row['position']) ?></td>
        <td>
          <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
          <a href="Index.php?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete?')">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>

  <?php
  if (isset($_GET['delete'])) {
      $id = $_GET['delete'];
      $conn->query("DELETE FROM employee WHERE id=$id");
      header("Location: Index.php");
      exit;
  }
  ?>
</body>
</html>
