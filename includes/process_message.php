<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize form data
    $name = htmlspecialchars(trim($_POST['name']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $phone = htmlspecialchars(trim($_POST['phone']));
    $project = htmlspecialchars(trim($_POST['project']));
    $subject = htmlspecialchars(trim($_POST['subject']));
    $message = htmlspecialchars(trim($_POST['message']));

    // Validate required fields
    if (empty($name) || empty($email) || empty($phone) || empty($project) || empty($subject) || empty($message)) {
        echo "Please fill in all required fields.";
        exit;
    }

    try {
        // Database connection
        require_once "dbh.inc.php";

        // Insert data into the messages table
        $query = "INSERT INTO messages (name, email, phone, project, subject, message) VALUES (:name, :email, :phone, :project, :subject, :message)";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':project', $project);
        $stmt->bindParam(':subject', $subject);
        $stmt->bindParam(':message', $message);

        if ($stmt->execute()) {
            // Set success message in session
            $_SESSION['success_message'] = "Submission requested successfully!";

            // Close the statement and connection
            $stmt = null;
            $pdo = null;

            // Redirect to thanku.php
            header("Location: ../thanku.php");
            exit();

        } else {
            echo "Failed to submit the message.";
        }

    } catch (PDOException $e) {
        die("Query Failed: " . $e->getMessage());
    }
}
?>
