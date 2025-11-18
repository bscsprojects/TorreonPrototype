<?php include 'db.php'; ?>

<?php
$doctors = $conn->query("SELECT * FROM doctors");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $doctor_id = $_POST['doctor_id'];
  $date = $_POST['date'];
  $time = $_POST['time'];
  $description = $_POST['description'];

  $stmt = $conn->prepare("INSERT INTO schedules (doctor_id, date, time, description) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("isss", $doctor_id, $date, $time, $description);
  $stmt->execute();

  echo "<script>alert('Schedule added successfully!'); window.location='manage_schedules.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Add Schedule</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">
<link rel="stylesheet" href="admin_style.css">
<style>/* Global */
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
    <a href="manage_schedules.php">Manage Schedules</a>
  </div>

  <div class="content">
    <h1 style="text-align:center;">Add Schedule</h1>
    
    <div style="display: flex; justify-content: center; align-items: center; height: 70vh;">
      <form method="POST" style="width: 100%; max-width: 450px;">
        <label>Doctor:</label>
        <select name="doctor_id" required>
          <option value="">Select Doctor</option>
          <?php while ($d = $doctors->fetch_assoc()): ?>
            <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['name']) ?></option>
          <?php endwhile; ?>
        </select><br>

        <label>Date:</label>
        <input type="date" name="date" required><br>

        <label>Time:</label>
        <input type="time" name="time" required><br>

        <label>Description:</label>
        <textarea name="description" required></textarea><br>

        <button type="submit">Add Schedule</button>
      </form>
    </div>
  </div>
</body>
</html>
