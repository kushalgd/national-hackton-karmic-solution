<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "can1");
if ($conn->connect_error) die("DB connection failed: " . $conn->connect_error);

$orders = $conn->query("SELECT * FROM meal_choices ORDER BY date DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard - Karmic Canteen</title>
  <style>
    body { background:#061124; color:white; font-family:Arial; padding:30px; }
    table { width:100%; border-collapse:collapse; margin-top:20px; background:#0b1220; border-radius:10px; }
    th, td { padding:12px; border-bottom:1px solid rgba(255,255,255,0.1); text-align:left; }
    th { background:#22c55e; color:#021; }
    button { margin-top:20px; padding:10px 14px; background:#ff6b6b; border:none; border-radius:6px; cursor:pointer; color:white; font-weight:bold; }
  </style>
</head>
<body>
  <h1>Welcome, Admin</h1>
  <h2>Employee Orders</h2>
  <table>
    <tr><th>Employee ID</th><th>Meal Type</th><th>Date</th></tr>
    <?php while($row = $orders->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row['emp_id']) ?></td>
        <td><?= htmlspecialchars($row['meal_type']) ?></td>
        <td><?= htmlspecialchars($row['date']) ?></td>
      </tr>
    <?php endwhile; ?>
  </table>

  <h2>New Notifications</h2>
  <div id="notifications"></div>

  <form method="POST" action="logout.php">
    <button type="submit">Logout</button>
  </form>

  <script>
  async function fetchNotifications() {
    const res = await fetch('fetch_notifications.php');
    const data = await res.json();
    if (data.length > 0) {
      document.getElementById('notifications').innerHTML = data.map(n => `<p>🔔 ${n.message}</p>`).join('');
    } else {
      document.getElementById('notifications').innerHTML = '<p>No new notifications.</p>';
    }
  }
  fetchNotifications();
  </script>
</body>
</html>
