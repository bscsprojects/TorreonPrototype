<?php include 'db.php'; ?>

<?php
// DELETE doctor
if (isset($_POST['confirm_delete'])) {
  $id = intval($_POST['delete_id']);
  $conn->query("DELETE FROM doctors WHERE id = $id");
  header("Location: manage_doctors.php");
  exit();
}

// UPDATE doctor
if (isset($_POST['update_doctor'])) {
  $id = intval($_POST['id']);
  $name = $_POST['name'];
  $specialization = $_POST['specialization'];
  $contact = $_POST['contact'];
  $available_days = $_POST['available_days'];

  $stmt = $conn->prepare("UPDATE doctors SET name=?, specialization=?, contact=?, available_days=? WHERE id=?");
  $stmt->bind_param("ssssi", $name, $specialization, $contact, $available_days, $id);
  $stmt->execute();
  header("Location: manage_doctors.php");
  exit();
}

// Fetch all doctors
$result = $conn->query("SELECT * FROM doctors");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Doctors</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">
<link rel="stylesheet" href="admin_style.css">
  <style>
    /* Global */
* { margin:0; padding:0; box-sizing:border-box; font-family:"Poppins", sans-serif; }
body { background: var(--bg); display:flex; min-height:100vh; }

/* Sidebar */
.sidebar {
  width: 240px;
  background: linear-gradient(180deg, var(--primary), var(--primary-dark));
  color: #fff;
  display: flex;
  flex-direction: column;
  padding: 30px 20px;
  position: fixed;
  height: 100%;
  box-shadow: 4px 0 20px var(--shadow);
  transition: width 0.3s ease;
}
.sidebar h2 {
  font-size: 1.8rem;
  margin-bottom: 40px;
  text-align: center;
  letter-spacing: 1px;
}
.sidebar a {
  text-decoration: none;
  color: #fff;
  padding: 12px 15px;
  border-radius: 10px;
  margin-bottom: 12px;
  display: block;
  font-weight: 500;
  transition: 0.3s;
}
.sidebar a:hover {
  background: rgba(255,255,255,0.15);
  transform: translateX(5px);
}
    /* ==== MODALS ==== */
    .modal {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.4);
      justify-content: center;
      align-items: center;
      z-index: 20;
    }
    .modal.active {
      display: flex;
    }
    .modal-content {
      background: white;
      padding: 25px;
      border-radius: 12px;
      width: 400px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.2);
      position: relative;
      animation: fadeIn 0.3s ease;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .modal-content h2 {
      color: var(--primary-dark);
      margin-bottom: 15px;
    }
    .modal-content label {
      display: block;
      font-weight: 500;
      margin: 8px 0 4px;
    }
    .modal-content input {
      width: 100%;
      padding: 8px;
      border-radius: 6px;
      border: 1px solid #ccc;
    }
    .modal-content button {
      margin-top: 15px;
      padding: 10px 15px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      transition: 0.3s;
    }
    .update-btn {
      background: var(--primary);
      color: white;
    }
    .update-btn:hover {
      background: var(--primary-dark);
    }
    .confirm-btn {
      background: #dc3545;
      color: white;
    }
    .confirm-btn:hover {
      background: #b02a37;
    }
    .cancel-btn {
      background: #6c757d;
      color: white;
      margin-left: 10px;
    }
    .cancel-btn:hover {
      background: #5a6268;
    }
    .close-btn {
      position: absolute;
      top: 10px;
      right: 12px;
      font-size: 20px;
      cursor: pointer;
      color: #555;
    }
    .close-btn:hover {
      color: red;
    }
  </style>
</head>
<body>
  <div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="add_doctor.php">Add Doctor</a>
    <a href="manage_doctors.php">Manage Doctors</a>
    <a href="add_schedule.php">Add Schedule</a>
    <a href="manage_schedules.php">Manage Schedules</a>
  </div>

  <div class="content">
    <h1>Manage Doctors</h1>
    <table>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Specialization</th>
        <th>Contact</th>
        <th>Available Days</th>
        <th>Actions</th>
      </tr>
      <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= htmlspecialchars($row['name']) ?></td>
          <td><?= htmlspecialchars($row['specialization']) ?></td>
          <td><?= htmlspecialchars($row['contact']) ?></td>
          <td><?= htmlspecialchars($row['available_days']) ?></td>
          <td>
            <button class="edit-btn" onclick="openEditModal(
              '<?= $row['id'] ?>',
              '<?= htmlspecialchars($row['name']) ?>',
              '<?= htmlspecialchars($row['specialization']) ?>',
              '<?= htmlspecialchars($row['contact']) ?>',
              '<?= htmlspecialchars($row['available_days']) ?>'
            )">Edit</button>

            <button class="delete-btn" onclick="openDeleteModal(<?= $row['id'] ?>)">Delete</button>
          </td>
        </tr>
      <?php endwhile; ?>
    </table>
  </div>

  <!-- Edit Modal -->
  <div class="modal" id="editModal">
    <div class="modal-content">
      <span class="close-btn" onclick="closeEditModal()">&times;</span>
      <h2>Edit Doctor</h2>
      <form method="POST">
        <input type="hidden" name="id" id="edit-id">
        <label>Name</label>
        <input type="text" name="name" id="edit-name" required>
        <label>Specialization</label>
        <input type="text" name="specialization" id="edit-specialization" required>
        <label>Contact</label>
        <input type="text" name="contact" id="edit-contact" required>
        <label>Available Days</label>
        <input type="text" name="available_days" id="edit-days" required>
        <button type="submit" name="update_doctor" class="update-btn">Update</button>
      </form>
    </div>
  </div>

  <!-- Delete Confirmation Modal -->
  <div class="modal" id="deleteModal">
    <div class="modal-content">
      <span class="close-btn" onclick="closeDeleteModal()">&times;</span>
      <h2>Confirm Delete</h2>
      <p>Are you sure you want to delete this doctor?</p>
      <form method="POST">
        <input type="hidden" name="delete_id" id="delete-id">
        <button type="submit" name="confirm_delete" class="confirm-btn">Yes, Delete</button>
        <button type="button" class="cancel-btn" onclick="closeDeleteModal()">Cancel</button>
      </form>
    </div>
  </div>

  <script>
    // EDIT MODAL
    function openEditModal(id, name, specialization, contact, days) {
      document.getElementById('edit-id').value = id;
      document.getElementById('edit-name').value = name;
      document.getElementById('edit-specialization').value = specialization;
      document.getElementById('edit-contact').value = contact;
      document.getElementById('edit-days').value = days;
      document.getElementById('editModal').classList.add('active');
    }
    function closeEditModal() {
      document.getElementById('editModal').classList.remove('active');
    }

    // DELETE MODAL
    function openDeleteModal(id) {
      document.getElementById('delete-id').value = id;
      document.getElementById('deleteModal').classList.add('active');
    }
    function closeDeleteModal() {
      document.getElementById('deleteModal').classList.remove('active');
    }
  </script>
</body>
</html>
