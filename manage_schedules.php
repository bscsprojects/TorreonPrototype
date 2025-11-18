<?php include 'db.php'; ?>

<?php
// DELETE schedule
if (isset($_POST['delete_id'])) {
  $id = intval($_POST['delete_id']);
  $conn->query("DELETE FROM schedules WHERE id = $id");
  header("Location: manage_schedules.php");
  exit();
}

// UPDATE schedule
if (isset($_POST['edit_id'])) {
  $id = intval($_POST['edit_id']);
  $doctor_id = intval($_POST['doctor_id']);
  $date = $_POST['date'];
  $time = $_POST['time'];
  $description = $_POST['description'];

  $stmt = $conn->prepare("UPDATE schedules SET doctor_id=?, date=?, time=?, description=? WHERE id=?");
  $stmt->bind_param("isssi", $doctor_id, $date, $time, $description, $id);
  $stmt->execute();
  header("Location: manage_schedules.php");
  exit();
}

// Fetch schedules
$sql = "
  SELECT schedules.id, schedules.doctor_id, doctors.name AS doctor_name, schedules.date, schedules.time, schedules.description
  FROM schedules
  JOIN doctors ON schedules.doctor_id = doctors.id
  ORDER BY schedules.date ASC, schedules.time ASC
";
$result = $conn->query($sql);

// Fetch doctors for dropdown
$doctors = $conn->query("SELECT * FROM doctors");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Manage Schedules</title>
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
}</style>
</head>
<body>

  <div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="add_doctor.php">Add Doctor</a>
    <a href="manage_doctors.php">Manage Doctors</a>
    <a href="add_schedule.php">Add Schedule</a>
    <a href="manage_schedules.php" class="active">Manage Schedules</a>
  </div>

  <div class="content">
    <h1>Manage Schedules</h1>

    <table>
      <tr>
        <th>ID</th>
        <th>Doctor</th>
        <th>Date</th>
        <th>Time</th>
        <th>Description</th>
        <th>Actions</th>
      </tr>
      <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= htmlspecialchars($row['doctor_name']) ?></td>
          <td><?= htmlspecialchars($row['date']) ?></td>
          <td><?= htmlspecialchars($row['time']) ?></td>
          <td><?= htmlspecialchars($row['description']) ?></td>
          <td>
            <button class="edit-btn"
              onclick="openEditModal('<?= $row['id'] ?>', '<?= $row['doctor_id'] ?>', '<?= $row['date'] ?>', '<?= $row['time'] ?>', '<?= htmlspecialchars($row['description'], ENT_QUOTES) ?>')">
              Edit
            </button>
            <button class="delete-btn" onclick="openDeleteModal('<?= $row['id'] ?>')">Delete</button>
          </td>
        </tr>
      <?php endwhile; ?>
    </table>
  </div>

  <!-- EDIT MODAL -->
  <div id="editModal" class="modal">
    <div class="modal-content">
      <span class="close" onclick="closeModal('editModal')">&times;</span>
      <h2>Edit Schedule</h2>
      <form method="POST">
        <input type="hidden" name="edit_id" id="edit_id">

        <label>Doctor:</label>
        <select name="doctor_id" id="doctor_id" required>
          <?php
          $doctors->data_seek(0);
          while ($doc = $doctors->fetch_assoc()):
          ?>
            <option value="<?= $doc['id'] ?>"><?= htmlspecialchars($doc['name']) ?></option>
          <?php endwhile; ?>
        </select>

        <label>Date:</label>
        <input type="date" name="date" id="date" required>

        <label>Time:</label>
        <input type="time" name="time" id="time" required>

        <label>Description:</label>
        <textarea name="description" id="description" required></textarea>

        <button type="submit" class="save-btn">Save Changes</button>
      </form>
    </div>
  </div>

  <!-- DELETE MODAL -->
  <div id="deleteModal" class="modal">
    <div class="modal-content">
      <span class="close" onclick="closeModal('deleteModal')">&times;</span>
      <h2>Confirm Delete</h2>
      <p>Are you sure you want to delete this schedule?</p>
      <form method="POST">
        <input type="hidden" name="delete_id" id="delete_id">
        <button type="submit" class="delete-confirm-btn">Yes, Delete</button>
        <button type="button" class="cancel-btn" onclick="closeModal('deleteModal')">Cancel</button>
      </form>
    </div>
  </div>

  <script>
    function openEditModal(id, doctor_id, date, time, description) {
      document.getElementById('edit_id').value = id;
      document.getElementById('doctor_id').value = doctor_id;
      document.getElementById('date').value = date;
      document.getElementById('time').value = time;
      document.getElementById('description').value = description;
      document.getElementById('editModal').style.display = 'block';
    }

    function openDeleteModal(id) {
      document.getElementById('delete_id').value = id;
      document.getElementById('deleteModal').style.display = 'block';
    }

    function closeModal(id) {
      document.getElementById(id).style.display = 'none';
    }

    window.onclick = function(event) {
      if (event.target.classList.contains('modal')) {
        event.target.style.display = 'none';
      }
    }
  </script>

</body>
</html>
