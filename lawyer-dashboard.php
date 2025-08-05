<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Lawyer Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    :root {
      --primary-color: #27548A;
      --light-color: #ffffff;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: var(--light-color);
    }

    .sidebar {
      background-color: var(--primary-color);
      min-height: 100vh;
      width: 240px;
    }

    .nav-link {
      font-size: 15px;
      padding: 10px 15px;
      border-radius: 5px;
    }

    .nav-link:hover, .nav-link.active {
      background-color: rgba(255, 255, 255, 0.1);
    }

    .main-content {
      padding: 30px;
      flex-grow: 1;
    }

    .card {
      border: none;
      border-radius: 8px;
      box-shadow: 0 0 8px rgba(0,0,0,0.05);
    }

    @media (max-width: 768px) {
      .sidebar {
        width: 100%;
        height: auto;
        flex-direction: row;
        overflow-x: auto;
      }
      .sidebar .nav {
        flex-direction: row !important;
        flex-wrap: nowrap;
        justify-content: space-around;
      }
      .main-content {
        padding: 15px;
      }
    }
    .sidebar {
  background-color: #27548A;
  color: white;
  min-height: 100vh;
  width: 240px;
}

@media (max-width: 768px) {
  .sidebar {
    width: 100%;
    height: auto;
    min-height: auto;
    overflow-x: auto;
  }
  .sidebar ul {
    flex-wrap: nowrap;
  }
}

  </style>
</head>
<body>
  <div class="d-flex flex-column flex-md-row">
    
    <?php include("sidebar.php"); ?>

    <div class="main-content">
      <h4 class="mb-3">Welcome, <?php echo $_SESSION['lawyer_name'] ?? 'Lawyer'; ?></h4>

      <div class="row g-3">
        <div class="col-md-4">
          <div class="card text-dark">
            <div class="card-body">
              <h6 class="card-title">Active Cases</h6>
              <p class="fs-4 fw-semibold mb-0">8</p>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card text-dark">
            <div class="card-body">
              <h6 class="card-title">Upcoming Appointments</h6>
              <p class="fs-4 fw-semibold mb-0">3</p>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card text-dark">
            <div class="card-body">
              <h6 class="card-title">New Messages</h6>
              <p class="fs-4 fw-semibold mb-0">2</p>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
