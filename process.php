<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['fields'])) {
    $fields = $_POST['fields'];
    $errors = [];

    if (in_array("name", $fields)) {
        $name = trim($_POST['name']);
        if (empty($name)) $errors[] = "Name is required.";
    }

    if (in_array("email", $fields)) {
        $email = trim($_POST['email']);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email.";
    }

    if (in_array("age", $fields)) {
        $age = $_POST['age'];
        if ($age < 10 || $age > 100) $errors[] = "Age must be 10-100.";
    }

    if (in_array("gender", $fields)) {
        $gender = $_POST['gender'];
        if (empty($gender)) $errors[] = "Gender required.";
    }

    if (in_array("feedback", $fields)) {
        $feedback = trim($_POST['feedback']);
        if (strlen($feedback) < 5) $errors[] = "Feedback too short.";
    }

    if (!empty($errors)) {
        echo "<h2>Form Errors:</h2>";
        foreach ($errors as $e) echo "<p style='color:red;'>- $e</p>";
        echo "<a href='javascript:history.back()'>Go Back</a>";
    } else {
        echo "<h2 style='color:green;'>Form Submitted Successfully!</h2>";
        foreach ($fields as $f) {
            echo "<p><b>" . ucfirst($f) . ":</b> " . htmlspecialchars($_POST[$f]) . "</p>";
        }
    }
} else {
    echo "<h2>No form data submitted. <a href='builder.php'>Start Again</a></h2>";
}
?>