<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize form data
    $name = trim($_POST['name']);
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $phone = trim($_POST['phone']);
    $laptopBrand = trim($_POST['laptopBrand']);
    $pickupDate = trim($_POST['pickupDate']);
    $pickupTime = trim($_POST['pickupTime']);

    // Validate required fields
    if (empty($name) || empty($email) || empty($phone) || empty($laptopBrand) || empty($pickupDate) || empty($pickupTime)) {
        echo "Please fill in all required fields.";
        exit;
    }

    try {
        // Include the database connection
        require_once "dbh.inc.php";

        // Prepare and execute the SQL statement to prevent SQL injection
        $query = "INSERT INTO reservations (name, email, phone, laptop_brand, pickup_date, pickup_time) VALUES (:name, :email, :phone, :laptopBrand, :pickupDate, :pickupTime)";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':laptopBrand', $laptopBrand);
        $stmt->bindParam(':pickupDate', $pickupDate);
        $stmt->bindParam(':pickupTime', $pickupTime);

        if ($stmt->execute()) {
            // Close the statement and connection
            $stmt = null;
            $pdo = null;

            // Redirect to thanku.php
            header("Location: ../thanku.php");
            exit();

        } else {
            echo "Failed to save reservation.";
        }

    } catch (PDOException $e) {
        die("Query Failed: " . $e->getMessage());
    }
}
?>
