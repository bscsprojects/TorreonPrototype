<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>HealthyBaryo Admin Panel</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<style>
:root {
  --primary: #007bff;
  --primary-dark: #004080;
  --bg: #f5f8ff;
  --card: #fff;
  --accent: #3da8ff;
  --radius: 12px;
  --shadow: rgba(0,0,0,0.1);
}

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
  flex: 1;
  padding: 40px 30px;
  background: var(--bg);
  animation: fadeIn 0.8s ease-in-out;
}
.content h1 {
  font-size: 2rem;
  color: var(--primary-dark);
  margin-bottom: 15px;
}
.content p {
  font-size: 1rem;
  color: var(--primary-dark);
  opacity: 0.85;
}

/* Cards for admin actions */
.card {
  background: var(--card);
  padding: 20px;
  border-radius: var(--radius);
  box-shadow: 0 4px 20px var(--shadow);
  margin-bottom: 20px;
  transition: 0.3s;
}
.card:hover {
  box-shadow: 0 8px 25px var(--shadow);
  transform: translateY(-2px);
}
.card a {
  text-decoration: none;
  color: var(--primary-dark);
  font-weight: 600;
  display: inline-block;
  transition: 0.3s;
}
.card a:hover { color: var(--primary); }

/* Header */
header {
  position: fixed;
  top:0; left:0; right:0;
  height: 70px;
  background: linear-gradient(90deg, var(--primary), var(--primary-dark));
  color: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.6rem;
  font-weight:600;
  box-shadow: 0 4px 15px rgba(0,0,0,0.15);
  z-index: 1000;
}

/* Fade In Animation */
@keyframes fadeIn { from {opacity:0; transform:translateY(10px);} to {opacity:1; transform:translateY(0);} }

/* Responsive */
@media(max-width: 1024px){
  .sidebar { width: 200px; }
  .content { margin-left: 220px; padding: 30px 20px; }
}
@media(max-width: 768px){
  body { flex-direction: column; }
  .sidebar { width: 100%; height: auto; position: relative; display:flex; flex-direction:row; overflow-x:auto; padding:10px; }
  .sidebar a { margin:0 10px; }
  .content { margin-left:0; padding:20px 15px; }
}
</style>
</head>
<body>

<header>
  HealthyBaryo Admin Panel
</header>

<div class="sidebar">
  <h2>Admin Panel</h2>
  <a href="add_doctor.php">Add Doctor</a>
  <a href="manage_doctors.php">Manage Doctors</a>
  <a href="add_schedule.php">Add Schedule</a>
  <a href="manage_schedules.php">Manage Schedules</a>
</div>

<div class="content">
  <h1>Welcome, Admin!</h1>
  <p>Use the sidebar to manage doctors and schedules.</p>

  <div class="card">
    <a href="add_doctor.php">➤ Add a new doctor</a>
  </div>
  <div class="card">
    <a href="manage_doctors.php">➤ Manage existing doctors</a>
  </div>
  <div class="card">
    <a href="add_schedule.php">➤ Add a new schedule</a>
  </div>
  <div class="card">
    <a href="manage_schedules.php">➤ Manage schedules</a>
  </div>
</div>

</body>
</html>
