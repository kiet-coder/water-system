<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fault_type = $_POST['fault_type'];
    $location = $_POST['location'];
    $description = $_POST['description'];
    $status = "Pending";
    $user_id = 1;

    $sql = "INSERT INTO faults (user_id, fault_type, location, description, status) VALUES ('$user_id', '$fault_type', '$location', '$description', '$status')";

    if ($conn->query($sql) === TRUE) {
        $last_id = $conn->insert_id;
        echo "FAULT REPORTED SUCCESSFULLY! Your Fault ID is: WF-" . $last_id . "<br><a href='index.html'>Go Home</a>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>