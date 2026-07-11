<?php
// process.php
require_once 'config.php';

$alertMessage = "";
$alertType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $cgpa = trim($_POST['cgpa']);
    $course = trim($_POST['course']);
    $address = trim($_POST['address']);
    
    // Server-side validation
    if (empty($name) || empty($email) || empty($cgpa) || empty($course) || empty($address) || empty($_FILES['photo']['name'])) {
        $alertMessage = "All fields are required!";
        $alertType = "danger";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $alertMessage = "Invalid email format!";
        $alertType = "danger";
    } elseif (!is_numeric($cgpa) || $cgpa < 0 || $cgpa > 10) {
        $alertMessage = "CGPA must be a number between 0.00 and 10.00!";
        $alertType = "danger";
    } else {
        // Duplicate Email Prevention
        $checkEmail = $conn->prepare("SELECT id FROM students WHERE email = ?");
        $checkEmail->bind_param("s", $email);
        $checkEmail->execute();
        $checkEmail->store_result();
        
        if ($checkEmail->num_rows > 0) {
            $alertMessage = "Duplicate email prevention: This email is already registered!";
            $alertType = "danger";
            $checkEmail->close();
        } else {
            $checkEmail->close();
            
            // Photo File Upload Handling
            $targetDir = "uploads/";
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0777, true);
            }
            
            $fileName = time() . "_" . basename($_FILES["photo"]["name"]);
            $targetFilePath = $targetDir . $fileName;
            $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);
            
            $allowTypes = array('jpg', 'png', 'jpeg', 'gif');
            if (in_array(strtolower($fileType), $allowTypes)) {
                if (move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFilePath)) {
                    
                    // Secure prepared statement to save record to MySQL
                    $stmt = $conn->prepare("INSERT INTO students (name, email, cgpa, course, address, photo) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt->bind_param("ssdsss", $name, $email, $cgpa, $course, $address, $fileName);
                    
                    if ($stmt->execute()) {
                        $alertMessage = "Success! Bootstrap alert activated.";
                        $alertType = "success";
                    } else {
                        $alertMessage = "No SQL errors allowed. Database insertion failed.";
                        $alertType = "danger";
                    }
                    $stmt->close();
                } else {
                    $alertMessage = "Error uploading your photo file.";
                    $alertType = "danger";
                }
            } else {
                $alertMessage = "Only JPG, JPEG, PNG, & GIF files are allowed.";
                $alertType = "danger";
            }
        }
    }
}

// Fetch all records for UI rendering
$result = $conn->query("SELECT * FROM students ORDER BY id DESC");
$totalStudents = $result->num_rows;
?>