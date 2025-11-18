<?php
$conn = new mysqli("localhost", "root", "", "healthybaryo");

// Delete doctor
if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);
  $conn->query("DELETE FROM doctors WHERE id=$id");
  header("Location: view_doctors.php");
  exit;
}

$result = $conn->query("SELECT * FROM doctors");
?>
<!DOCTYPE html>
<html>
<head>
  <title>View Doctors</title>
      <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">
<link rel="stylesheet" href="admin_style.css">
</head>
<body>
  <?php include 'admin.php'; ?>
  <div class="content">
    <h2>View Doctors</h2>
    <table>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Specialization</th>
        <th>Contact</th>
        <th>Available Days</th>
        <th>Actions</th>
      </tr>
      <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['name'] ?></td>
        <td><?= $row['specialization'] ?></td>
        <td><?= $row['contact'] ?></td>
        <td><?= $row['available_days'] ?></td>
        <td>
          <a href="admin.php?id=<?= $row['id'] ?>" class="edit-btn">Edit</a>
          <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this doctor?');" class="delete-btn">Delete</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>
</body>
</html>
