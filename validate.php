<?php

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $contact = trim($_POST['contact']);
    $organization = trim($_POST['organization']);
    $session = trim($_POST['session']);
    $event_date = trim($_POST['event_date']);
    $interest = trim($_POST['interest']);
    $file = $_FILES['document'];

    // Empty field validation
    if ($fullname == "") $errors[] = "Full Name is required.";
    if ($email == "") $errors[] = "Email Address is required.";
    if ($contact == "") $errors[] = "Contact Number is required.";
    if ($organization == "") $errors[] = "Organization / University is required.";
    if ($session == "") $errors[] = "Event session must be selected.";
    if ($event_date == "") $errors[] = "Event date is required.";
    if ($interest == "") $errors[] = "Areas of interest is required.";

    // Email validation
    if ($email != "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    // Contact number validation
    if ($contact != "") {
        if (!ctype_digit($contact) || strlen($contact) != 10) {
            $errors[] = "Contact number must contain exactly 10 digits.";
        }
    }

    // Event date validation
    $currentDate = date("Y-m-d");

    if ($event_date != "") {
        if ($event_date < $currentDate) {
           $errors[] = "Event date cannot be a past date.";
        }
    }

    // File validation
    if ($file['name'] == "") {
        $errors[] = "File upload is required.";
    } else {
        $allowedTypes = ['application/pdf', 'image/jpeg', 'image/png'];
        if (!in_array($file['type'], $allowedTypes)) {
            $errors[] = "Only PDF, JPG, or PNG files are allowed.";
        }
    }

    // Output
    if (!empty($errors)) {
        echo "<h3>Validation Errors</h3><ul>";
        foreach ($errors as $error) {
            echo "<li>$error</li>";
        }
        echo "</ul>";
    } else {
        echo "<h2>Event registration completed successfully!</h2>";
    }
}
?>
