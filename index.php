<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>HealthyBaryo - Barangay Tabon Health Center</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      overflow-x: hidden;
      background: #f5f8ff;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    /* Header / Hero Section */
   .hero {
  position: relative;
  width: 100%;
  height: 100vh;
  background: url('images/healthybaryo.jpg') center/cover no-repeat;
}

    .hero-img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      position: absolute;
      top: 0;
      left: 0;
      animation: fadeSlide 24s infinite;
    }

    /* Overlay */
    .overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 40, 80, 0.55);
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      color: white;
      padding: 0 20px;
    }

    .overlay h1 {
      font-size: 3rem;
      font-weight: 600;
      letter-spacing: 1px;
      margin-bottom: 15px;
      animation: slideUp 1s ease forwards;
    }

    .overlay p {
      font-size: 1.1rem;
      margin-bottom: 30px;
      max-width: 700px;
      line-height: 1.6;
      opacity: 0.95;
      animation: fadeIn 1.3s ease forwards;
    }

    /* Button */
    .btn {
      background: linear-gradient(90deg, #007bff, #004080);
      color: white;
      padding: 12px 30px;
      border-radius: 30px;
      text-decoration: none;
      font-weight: 600;
      font-size: 1rem;
      letter-spacing: 0.5px;
      transition: all 0.3s ease;
      animation: fadeIn 1.5s ease forwards;
    }

    .btn:hover {
      background: linear-gradient(90deg, #0056b3, #002b80);
      transform: translateY(-3px);
      box-shadow: 0 4px 15px rgba(0, 64, 128, 0.4);
    }

    /* Footer */
    footer {
      background: #004080;
      color: #fff;
      text-align: center;
      padding: 15px 0;
      font-size: 0.95rem;
      margin-top: auto;
      letter-spacing: 0.3px;
    }

    /* Animations */
    @keyframes fadeSlide {
      0%, 33% { background-image: url('images/healthybaryo1.jpg'); opacity: 1; }
      33.1%, 66% { background-image: url('images/healthybaryo2.jpg'); opacity: 1; }
      66.1%, 100% { background-image: url('images/healthybaryo3.jpg'); opacity: 1; }
    }

    @keyframes slideUp {
      from { transform: translateY(30px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
    }

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    /* Responsive */
    @media (max-width: 768px) {
      .overlay h1 {
        font-size: 2.2rem;
      }

      .overlay p {
        font-size: 1rem;
      }

      .btn {
        font-size: 0.9rem;
        padding: 10px 24px;
      }
    }

    @media (max-width: 480px) {
      .overlay h1 {
        font-size: 1.8rem;
      }

      .overlay p {
        font-size: 0.9rem;
      }
    }
  </style>
</head>
<body>

  <div class="hero">
    <div class="overlay">
      <h1>HEALTHYBARYO</h1>
      <p>Integrated Health Management System for Barangay Tabon Health Center — your digital partner for efficient healthcare services.</p>
      <a href="view_home.php" class="btn">View Clinic Schedules</a>
    </div>
  </div>

</body>
</html>
