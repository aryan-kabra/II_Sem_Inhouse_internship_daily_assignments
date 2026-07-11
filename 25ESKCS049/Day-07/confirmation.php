<?php

$errors = [];

$fullName = trim($_POST['fullName']);
$email = trim($_POST['email']);
$phone = trim($_POST['phone']);
$birthDate = $_POST['birthDate'];
$gender = $_POST['gender'] ?? "";
$password = $_POST['password'];
$confirmPassword = $_POST['confirmPassword'];
$city = $_POST['city'];
$course = $_POST['course'];
$address = trim($_POST['address']);

if ($fullName == "")
{
    $errors[] = "Full Name is required.";
}

if (preg_match('/[0-9]/', $fullName))
{
    $errors[] = "Name should not contain numbers.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL))
{
    $errors[] = "Invalid Email Address.";
}

if (strlen($phone) != 10)
{
    $errors[] = "Phone Number must be 10 digits.";
}

if ($gender == "")
{
    $errors[] = "Please select Gender.";
}

if ($course == "")
{
    $errors[] = "Please select Course.";
}

if ($city == "")
{
    $errors[] = "Please select City.";
}

if (strlen($address) < 10)
{
    $errors[] = "Address should contain at least 10 characters.";
}

if ($password != $confirmPassword)
{
    $errors[] = "Passwords do not match.";
}

if(count($errors)>0)
{
    echo "<h2>Errors</h2>";
    echo "<ul>";

    foreach($errors as $error)
    {
        echo "<li>$error</li>";
    }

    echo "</ul>";

    echo "<a href='registration.php'>Go Back</a>";
}
else
{
    echo "<h2>Registration Successful</h2>";

    echo "<b>Full Name:</b> $fullName <br><br>";
    echo "<b>Email:</b> $email <br><br>";
    echo "<b>Phone:</b> $phone <br><br>";
    echo "<b>Birth Date:</b> $birthDate <br><br>";
    echo "<b>Gender:</b> $gender <br><br>";
    echo "<b>City:</b> $city <br><br>";
    echo "<b>Course:</b> $course <br><br>";
    echo "<b>Address:</b> $address <br><br>";

    if($_FILES['photo']['name']!="")
    {
        echo "<b>Photo:</b> ".$_FILES['photo']['name'];
    }
    else
    {
        echo "<b>Photo:</b> No Photo Uploaded";
    }
}
?>