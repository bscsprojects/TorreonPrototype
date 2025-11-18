<?php
include 'db.php';

$sql = "
  SELECT schedules.id, doctors.name AS doctor_name, schedules.date, schedules.time, schedules.description
  FROM schedules
  JOIN doctors ON schedules.doctor_id = doctors.id
  ORDER BY schedules.date ASC, schedules.time ASC
";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Doctor Schedules | HealthyBaryo</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
    }

    body {
      background-color: #f5f8ff;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    /* Header */
    header {
      background: linear-gradient(90deg, #007bff, #004080);
      color: #fff;
      padding: 18px 0;
      text-align: center;
      font-size: 1.6rem;
      font-weight: 600;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
    }

    /* Main content */
    .content {
      flex: 1;
      margin: 30px auto;
      width: 95%;
      max-width: 1100px;
      background: #fff;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      animation: fadeIn 0.8s ease-in-out;
    }

    h1 {
      color: #004080;
      text-align: center;
      margin-bottom: 25px;
      font-weight: 600;
      letter-spacing: 0.5px;
    }

    /* Button */
    .btn-back {
      display: inline-block;
      margin-bottom: 20px;
      background: #007bff;
      color: #fff;
      padding: 10px 22px;
      border-radius: 30px;
      text-decoration: none;
      font-weight: 600;
      font-size: 15px;
      transition: 0.3s ease;
    }

    .btn-back:hover {
      background: #0056b3;
      transform: scale(1.05);
    }

    /* Table */
    .table-container {
      overflow-x: auto;
      border-radius: 10px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      min-width: 600px;
    }

    th, td {
      border: 1px solid #ddd;
      padding: 12px 15px;
      text-align: center;
      font-size: 0.95rem;
    }

    th {
      background: #004080;
      color: white;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    tr:nth-child(even) {
      background-color: #f2f6ff;
    }

    tr:hover {
      background-color: #e8f0fe;
      transition: 0.3s;
    }

    /* Footer */
    footer {
      background: #004080;
      color: #fff;
      text-align: center;
      padding: 15px 0;
      margin-top: auto;
      font-size: 0.95rem;
    }

    /* Animation */
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* Responsive */
    @media (max-width: 768px) {
      h1 {
        font-size: 1.4rem;
      }

      .content {
        padding: 20px;
      }

      th, td {
        padding: 10px;
        font-size: 0.85rem;
      }

      .btn-back {
        font-size: 14px;
        padding: 8px 18px;
      }
    }

    @media (max-width: 480px) {
      header {
        font-size: 1.2rem;
        padding: 12px 0;
      }

      h1 {
        font-size: 1.2rem;
      }
    }
    /* NAVIGATION */
    nav {
      background: #007bff;
      display: flex;
      justify-content: center;
      gap: 25px;
      padding: 12px 0;
      transition: 0.3s;
    }

    nav a {
      color: white;
      text-decoration: none;
      font-weight: 500;
      transition: color 0.3s;
    }

    nav a:hover {
      color: #d9e9ff;
    }
    /* FOOTER SECTION WITH IMAGES */
footer {
  background: #004080;
  padding: 60px 5% 25px;
  color: white;
  margin-top: 60px;
}

.footer-content {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 40px;
  flex-wrap: wrap;
}
/* Responsive tweaks */
@media (max-width: 768px) {
  .footer-content {
    flex-direction: column;
    align-items: center;
    text-align: center;
    gap: 30px;
  }
  
  .footer-images {
    flex-direction: row;
    justify-content: center;
    flex-wrap: wrap;
    gap: 15px;
  }
  
  .footer-images img {
    width: 45%;
    max-width: 200px;
    height: auto;
  }
  
  .footer-text {
    text-align: center;
    max-width: 90%;
  }
}

@media (max-width: 480px) {
  .footer-images {
    flex-direction: column;
    gap: 10px;
  }

  .footer-images img {
    width: 100%;
    height: auto;
  }

  .footer-text h3 {
    font-size: 1.4rem;
  }

  .footer-text p {
    font-size: 0.9rem;
  }
}
/* Image Group */
.footer-images {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.footer-images img {
  width: 230px;
  height: 160px;
  object-fit: cover;
  border-radius: 18px;
  transition: 0.3s;
}

/* Hover image zoom like your card hover effect */
.footer-images img:hover {
  transform: scale(1.05);
}

/* Text Area */
.footer-text {
  max-width: 450px;
  text-align: left;
}

.footer-text h3 {
  font-size: 1.8rem;
  margin-bottom: 10px;
  font-weight: 600;
}

.footer-text p {
  font-size: 1rem;
  opacity: 0.9;
  margin-bottom: 20px;
}

.footer-btn {
  display: inline-block;
  padding: 10px 22px;
  background: #ffc107;
  border-radius: 8px;
  text-decoration: none;
  color: #333;
  font-weight: 600;
  transition: 0.3s;
}

.footer-btn:hover {
  background: #ffdb58;
}

/* Bottom Copyright */
.footer-bottom {
  text-align: center;
  margin-top: 40px;
  font-size: 0.9rem;
  opacity: 0.85;
}

/* Responsive */
@media (max-width: 768px) {
  .footer-content {
    flex-direction: column;
    text-align: center;
  }
  .footer-text {
    text-align: center;
  }
  .footer-images {
    flex-direction: row;
  }
}/* Header / topbar */
    header {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      height: 72px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 12px 28px;
      background: linear-gradient(90deg, rgba(11,88,166,0.98), rgba(7,71,122,0.95));
      color: #fff;
      box-shadow: 0 6px 20px rgba(3,33,66,0.12);
      z-index: 1100;
    }

    .brand {
      display:flex;
      gap:14px;
      align-items:center;
    }

    .brand .logo-shape{
      width:52px; height:52px;
      border-radius:10px;
      background: linear-gradient(180deg,var(--accent),var(--primary));
      display:flex; align-items:center; justify-content:center;
      box-shadow: 0 6px 16px rgba(11,88,166,0.18);
      font-weight:700; color:#fff; font-size:1.05rem;
    }

    .brand h1 {
      font-size:1.05rem;
      font-weight:700;
      letter-spacing:0.4px;
    }
    .brand p { font-size:0.82rem; color: rgba(255,255,255,0.9); margin-top:3px; }

    /* Nav (desktop) */
    nav#nav-links {
      display:flex;
      gap:18px;
      align-items:center;
    }
    nav#nav-links a {
      color: rgba(255,255,255,0.95);
      text-decoration:none;
      padding:8px 12px;
      border-radius:8px;
      font-weight:600;
      transition: background .18s ease, transform .12s ease;
      font-size:0.95rem;
    }
    nav#nav-links a:hover,
    nav#nav-links a:focus {
      background: rgba(255,255,255,0.08);
      outline: none;
      transform: translateY(-2px);
    }
    nav#nav-links a.active {
      background: rgba(255,255,255,0.12);
      box-shadow: inset 0 -3px 0 rgba(255,255,255,0.06);
    }

    /* Primary CTA */
    .primary-cta {
      display:inline-block;
      background: linear-gradient(90deg,var(--accent),var(--primary));
      color:#fff;
      padding:10px 18px;
      border-radius:10px;
      font-weight:700;
      box-shadow: 0 8px 24px rgba(11,88,166,0.12);
      transition: transform .14s ease, box-shadow .14s ease;
    }
    .primary-cta:focus{ box-shadow: var(--focus); outline: none; }
    .primary-cta:hover{ transform: translateY(-3px); }


  </style>
</head>
<body>
  <header>
    HealthyBaryo — Doctor Schedules
  </header>
 <nav id="nav-links">
    <a href="view_home.php">About Us</a>
    <a href="view_home.php">Services</a>
    <a href="view_home.php">Facilities</a>
    <a href="view_schedules.php">View Schedule</a>
  </nav>
  <div class="content">
    <h1>Available Doctor Schedules</h1>

    <div style="text-align: center;">
      <a href="index.php" class="btn-back">← Back to Home</a>
    </div>

    <div class="table-container">
      <table>
        <thead>
          <tr>
            <th>Doctor</th>
            <th>Date</th>
            <th>Time</th>
            <th>Description</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($row['doctor_name']) ?></td>
                <td><?= htmlspecialchars($row['date']) ?></td>
                <td><?= htmlspecialchars($row['time']) ?></td>
                <td><?= htmlspecialchars($row['description']) ?></td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="4">No schedules available at the moment.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
<footer>
  <div class="footer-content">
    <div class="footer-images">
      <img src="images/22.jpg" alt="">
      <img src="images/222.jpg" alt="">
    </div>

    <div class="footer-text">
      <h3>Barangay Tabon Health Center</h3>
      <p>"Committed to Accessible and Compassionate Community Healthcare"</p>
   
    </div>
  </div>

  <p class="footer-bottom">© 2025 Barangay Tabon Health Center | HealthyBaryo System</p>
</footer>
</body>
</html>
