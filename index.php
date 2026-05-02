<?php
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>College Management System</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container-fluid">
  <div class="row">

    <!-- Sidebar -->
    <div class="col-md-2 sidebar">
      <h5 class="text-align-left" >College Management System</h5>
      <a href="index.php?page=dashboard">Dashboard</a>
      <a href="index.php?page=students">Students</a>
      <a href="index.php?page=teachers">Teachers</a>
      <a href="index.php?page=attendance">Attendance</a>
      <a href="index.php?page=fees">Fees</a>
    </div>

    <!-- Dynamic Content -->
    <div class="col-md-10 p-4">
      <?php
        if($page == 'dashboard') include('dashboard.php');
        elseif($page == 'students') include('students.php');
        elseif($page == 'teachers') include('teachers.php');
        elseif($page == 'attendance') include('attendance.php');
        elseif($page == 'fees') include('fees.php');
      ?>
    </div>

  </div>
</div>

</body>
</html>
