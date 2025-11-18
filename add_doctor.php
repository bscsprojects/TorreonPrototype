<?php include 'db.php'; ?>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['name'];
  $specialization = $_POST['specialization'];
  $contact = $_POST['contact'];
  $available_days = $_POST['available_days'];

  $stmt = $conn->prepare("INSERT INTO doctors (name, specialization, contact, available_days) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("ssss", $name, $specialization, $contact, $available_days);
  $stmt->execute();

  echo "<script>alert('Doctor added successfully!'); window.location='manage_doctors.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Doctor | HealthyBaryo Admin</title>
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
/* Main content */
.content {
  margin-left: 260px;
  flex:1;
  padding: 40px 30px;
  background: var(--bg);
  animation: fadeIn 0.8s ease-in-out;
}
.content h1 {
  font-size: 2rem;
  color: var(--primary-dark);
  text-align: center;
  margin-bottom: 30px;
}

/* Form styles */
form {
  background: #fff;
  padding: 30px;
  border-radius: 12px;
  box-shadow: 0 4px 20px rgba(0,0,0,0.1);
  display: flex;
  flex-direction: column;
  gap: 20px;
  width: 100%;
  max-width: 450px;
}

.form-group {
  display: flex;
  flex-direction: column;
}

.form-group label {
  font-weight: 500;
  color: #004080;
  margin-bottom: 6px;
}

.form-group input {
  padding: 12px 15px;
  border-radius: 8px;
  border: 1px solid #ccc;
  font-size: 1rem;
  transition: 0.3s;
  width: 100%;
}

.form-group input:focus {
  border-color: #007bff;
  outline: none;
  box-shadow: 0 0 5px rgba(0,123,255,0.3);
}

button {
  padding: 12px 20px;
  background: #004080;
  color: #fff;
  font-weight: 600;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  transition: 0.3s;
}

button:hover {
  background: #007bff;
}

/* FadeIn Animation */
@keyframes fadeIn { from {opacity:0; transform:translateY(10px);} to {opacity:1; transform:translateY(0);} }

/* Responsive */
@media(max-width:1024px){ .sidebar{width:200px;} .content{margin-left:220px; padding:30px 20px;} }
@media(max-width:768px){
  body{flex-direction:column;}
  .sidebar{width:100%; height:auto; position:relative; display:flex; flex-direction:row; overflow-x:auto; padding:10px;}
  .sidebar a{margin:0 10px;}
  .content{margin-left:0; padding:20px 15px;}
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
  <h1>Add Doctor</h1>
  <div style="display:flex; justify-content:center; align-items:center;">
    <form method="POST">
  <div class="form-group">
    <label for="name">Name:</label>
    <input type="text" name="name" id="name" required>
  </div>
  <div class="form-group">
    <label for="specialization">Specialization:</label>
    <input type="text" name="specialization" id="specialization" required>
  </div>
  <div class="form-group">
    <label for="available_days">Available Days:</label>
    <input type="text" name="available_days" id="available_days" required>
  </div>
  <button type="submit">Add Doctor</button>
</form>
  </div>
</div>

</body>
</html>
