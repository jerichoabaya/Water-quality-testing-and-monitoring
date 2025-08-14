<?php 
include("../includes/db.php");

$station_id = isset($_GET['station_id']) ? $_GET['station_id'] : null;
$station = null;

if ($station_id) {
  $sql = "SELECT * FROM refilling_stations WHERE id = ?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("i", $station_id);
  $stmt->execute();
  $result = $stmt->get_result();
  $station = $result->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Water Quality Monitor</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
  <style>
    body {
      background: #0e1117;
      font-family: 'Segoe UI', sans-serif;
      color: #fff;
    }
    .navbar {
      background-color: #1f2733;
      box-shadow: 0 2px 10px rgba(0, 198, 255, 0.2);
    }
    .navbar-brand, .nav-link, .btn {
      color: #fff;
    }
    .navbar-nav .nav-link:hover {
      color: #00c6ff;
    }
    .container {
      background: #1f2733;
      border-radius: 20px;
      padding: 30px;
      margin-top: 30px;
      box-shadow: 0 0 30px rgba(0, 198, 255, 0.1);
    }
    .station-name {
      font-size: 22px;
      font-weight: bold;
      color: #00c6ff;
      text-align: center;
    }
    .station-address {
      font-size: 14px;
      color: #ccc;
      text-align: center;
      margin-bottom: 20px;
    }
    .timestamp {
      text-align: center;
      font-size: 14px;
      color: #aaa;
      margin-bottom: 30px;
    }


    .gauge {
  position: relative;
  width: 300px;
  height: 300px;
  border-radius: 50%;
  background: conic-gradient(
    from 220deg,
    #00c6ff 0deg,
    #28a745 70deg,
    #ffc107 140deg,
    #dc3545 210deg,
    #dc3545 280deg,
    transparent 280deg,
    transparent 360deg
  );
  border: 10px solid rgb(46, 42, 42);
  box-shadow: inset 0 0 10px #000, 0 0 20px #000;
}

.gauge::after {
  content: "";
  position: absolute;
  top: 35px;
  left: 35px;
  right: 35px;
  bottom: 35px;
  background: #1e1e1e;
  border-radius: 50%;
  z-index: 1;
}

.gauge::before {
  content: "";
  position: absolute;
  top: 0px;
  left: 0px;
  right: 0px;
  bottom: 0px;
  border-radius: 50%;
  border: 12px solid #1e1e1e;
  z-index: 2;
}

.needle {
  position: absolute;
  width: 4px;
  height: 120px;
  background: #ccc;
  bottom: 50%;
  left: 50%;
  transform-origin: bottom center;
  transform: rotate(-130deg);
  z-index: 2;
}

.center-dot {
  position: absolute;
  width: 20px;
  height: 20px;
  background: #333;
  border-radius: 50%;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  z-index: 3;
}

.lcd-display {
  position: absolute;
  top: 70%;
  left: 50%;
  transform: translateX(-50%);
  padding: 0px 12px;
  background: #0E0F1A;
  color: #00FFCC;
  font-family: 'Courier New', monospace;
  font-size: 36px;
  font-weight: bold;
  border-radius: 10px;
  border: 2px solid rgb(0, 157, 255);
  box-shadow:
    0 0 10px #00A3FF,
    inset 0 0 5px #004d40,
    0 0 20px rgba(0, 255, 204, 0.3);
  z-index: 4;
  transition: all 0.4s ease-in-out;
}

.status-svg {
  position: absolute;
  top: 0;
  left: 0;
  width: 290px;
  height: 290px;
  pointer-events: none;
  z-index: 4;
}

.arc-text {
  font-size: 14px;
  font-weight: bold;
  letter-spacing: 1px;
  fill: white;
}

.safe-text { fill: #00c6ff; }
.neutral-text { fill: #28a745; }
.warning-text { fill: #ffc107; }
.fail-text { fill: #dc3545; }

.gauge-label {
  margin-top: 10px;
  color: white;
  font-size: 32px;
  text-align: center;
  font-weight: bold;
  animation: glow 1s infinite alternate;
}

@keyframes glow {
  from {
    text-shadow: 0 0 5px #00f7ff, 0 0 10px #00e0ff;
  }
  to {
    text-shadow: 0 0 15px #00f7ff, 0 0 25px #00e0ff;
  }
}


  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
      <a class="navbar-brand" href="#"><i class="fas fa-tint"></i> Water Quality Monitor System</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
        <li class="nav-item">
           <a class="nav-link" href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="notifications.php"><i class="fas fa-bell"></i> Notifications</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="stations.php"><i class="fas fa-building"></i> Stations</a>
          </li>
          <li class="nav-item">
  <a class="nav-link" href="settings.php"><i class="fas fa-cog"></i> Settings</a>
</li>
          <li class="nav-item">
            <a class="nav-link" href="login.php"><i class="fas fa-sign-out-alt"></i> Log Out</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
  <div class="container mt-4">
    <?php if ($station): ?>
      <div class="station-details">
        <div class="station-name"><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($station['name']) ?></div>
        <div class="station-address"><?= htmlspecialchars($station['location']) ?></div>
        <div class="sensor-id text-center">
          <p><strong>Sensor ID:</strong> <?= htmlspecialchars($station['device_sensor_id']) ?></p>
        </div>
      </div>
    <?php else: ?>
      <p class="text-center text-warning">Please Select Station First!</p>
    <?php endif; ?>
    <div class="timestamp">Date: <span id="date"></span> | Time: <span id="time"></span></div>
    <div class="d-flex flex-wrap justify-content-center text-center" style="gap: 40px;">

    

    <?php
$parameters = ['pH', 'Color', 'Turbidity', 'Arsenic', 'Residual Chlorine', 'Lead', 'Cadmium', 'Total Disolved Solids', 'Nitrate'];
foreach ($parameters as $param):
?>
  <div class="mb-5">
    <div class="gauge">
      <div class="needle" id="needle-<?= strtolower(str_replace(' ', '-', $param)) ?>"></div>
      <div class="center-dot"></div>
      <div class="lcd-display" id="<?= strtolower(str_replace(' ', '-', $param)) ?>-value">0.00</div>

      <svg class="status-svg" viewBox="0 0 350 350">
      <defs>
  <path id="arc-safe-<?= strtolower(str_replace(' ', '-', $param)) ?>" d="M 75 230 A 125 125 0 0 1 140 60" />
  <path id="arc-neutral-<?= strtolower(str_replace(' ', '-', $param)) ?>" d="M 75 120 A 125 125 0 0 1 180 60" />
  <path id="arc-warning-<?= strtolower(str_replace(' ', '-', $param)) ?>" d="M 195 70 A 125 125 0 0 1 280 140" />
  <path id="arc-fail-<?= strtolower(str_replace(' ', '-', $param)) ?>" d="M 275 170 A 100 100 0 0 1 255 240" />
</defs>


        <text class="arc-text safe-text"><textPath href="#arc-safe-<?= strtolower(str_replace(' ', '-', $param)) ?>">SAFE</textPath></text>
        <text class="arc-text neutral-text"><textPath href="#arc-neutral-<?= strtolower(str_replace(' ', '-', $param)) ?>">NEUTRAL</textPath></text>
        <text class="arc-text warning-text"><textPath href="#arc-warning-<?= strtolower(str_replace(' ', '-', $param)) ?>">WARNING</textPath></text>
        <text class="arc-text fail-text"><textPath href="#arc-fail-<?= strtolower(str_replace(' ', '-', $param)) ?>">FAILED</textPath></text>
      </svg>
    </div>
    <div class="gauge-label"><?= htmlspecialchars($param) ?></div>
  </div>
  <?php endforeach; ?>
</div> <!-- Close the row -->



  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    function updateTime() {
      const now = new Date();
      document.getElementById('time').textContent = now.toLocaleTimeString();
      document.getElementById('date').textContent = now.toLocaleDateString();
    }
    setInterval(updateTime, 1000);
    updateTime();
  </script>

<div class="text-center mt-5">
  <img src="parameters.png" alt="Water Quality Parameters" class="img-fluid" style="max-width: 1000px;">
</div>


</body>
</html>