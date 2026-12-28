<?php include 'db.php'; ?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Admin Dashboard</title>
<style>body{font-family:Arial;background:#f0f8ff;padding:20px}table{width:100%;background:white;border-collapse:collapse}th,td{padding:10px;border:1px solid #ccc;text-align:left}th{background:#007bff;color:white}</style>
</head><body>
<h2>💧 Admin Dashboard - Real Faults</h2>
<p><a href="index.html">Back Home</a></p>
<table>
<tr><th>ID</th><th>Type</th><th>Location</th><th>Description</th><th>Status</th><th>Date</th></tr>
<?php
$result = $conn->query("SELECT * FROM faults ORDER BY id DESC");
while($row = $result->fetch_assoc()){
 echo "<tr><td>WF-".$row['id']."</td><td>".$row['fault_type']."</td><td>".$row['location']."</td><td>".$row['description']."</td><td>".$row['status']."</td><td>".$row['date_reported']."</td></tr>";
}
?>
</table>
</body></html>