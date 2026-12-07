<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$requiredFields = array('name', 'email', 'age', 'gender', 'position', 'address', 'address2');
$formIsValid = true;

foreach ($requiredFields as $field) {
    if (!isset($_POST[$field]) || !is_string($_POST[$field]) || trim($_POST[$field]) === '') {
        $formIsValid = false;
        break;
    }
}

if ($formIsValid) {
    $age = filter_var($_POST['age'], FILTER_VALIDATE_INT);
    $formIsValid = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL) !== false
        && $age !== false
        && $age >= 0
        && $age <= 255
        && in_array($_POST['gender'], array('male', 'female'), true)
        && in_array($_POST['position'], array('chef', 'Waiter', 'manager'), true);
}

if ($formIsValid) {
    try {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $conn = mysqli_connect("localhost", "root", "", "restaurantjob");
        mysqli_set_charset($conn, "utf8mb4");

        $statement = mysqli_prepare(
            $conn,
            'INSERT INTO applications (name, email, age, gender, `position`, address, address2)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );

        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $gender = $_POST['gender'];
        $position = $_POST['position'];
        $address = trim($_POST['address']);
        $address2 = trim($_POST['address2']);

        mysqli_stmt_bind_param(
            $statement,
            'ssissss',
            $name,
            $email,
            $age,
            $gender,
            $position,
            $address,
            $address2
        );
        mysqli_stmt_execute($statement);
        mysqli_stmt_close($statement);
        mysqli_close($conn);

        $_SESSION['flash_message'] = array(
            'type' => 'success',
            'text' => 'Your application was submitted successfully.'
        );
    } catch (mysqli_sql_exception $exception) {
        error_log('Database error while saving job application: ' . $exception->getMessage());
        $_SESSION['flash_message'] = array(
            'type' => 'danger',
            'text' => 'We could not save your application right now. Please try again later.'
        );
    }
} else {
    $_SESSION['flash_message'] = array(
        'type' => 'danger',
        'text' => 'Please complete all required fields with valid values.'
    );
}

header('Location: index.php');
exit;