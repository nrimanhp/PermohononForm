<?php
session_set_cookie_params(
    0,
    '/',
    '',
    isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    true
);
session_start();

$fields = array('name', 'ic', 'email', 'age', 'gender', 'position', 'address', 'address2');

function goBack()
{
    header('Location: index.php');
    exit;
}

function connectDatabase()
{
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $connection = mysqli_connect('localhost', 'root', '', 'restaurantjob');
    mysqli_set_charset($connection, 'utf8mb4');
    return $connection;
}

function formData($source, $fields)
{
    $data = array();
    foreach ($fields as $field) {
        $data[$field] = isset($source[$field]) && is_scalar($source[$field])
            ? trim((string) $source[$field])
            : '';
    }
    return $data;
}

if (!isset($_SERVER['REQUEST_METHOD']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    goBack();
}

if (isset($_POST['load_source']) && is_string($_POST['load_source'])) {
    $data = array_fill_keys($fields, '');
    $source = $_POST['load_source'];
    $message = 'Tiada data ditemui.';
    $messageType = 'info';

    if ($source === 'session') {
        if (isset($_SESSION['form_data']) && is_array($_SESSION['form_data'])) {
            $data = formData($_SESSION['form_data'], $fields);
            $message = 'Data session dipaparkan.';
        }
    } elseif ($source === 'cookies') {
        if (isset($_COOKIE['application_data']) && is_string($_COOKIE['application_data'])) {
            $savedCookie = json_decode($_COOKIE['application_data'], true);
            if (is_array($savedCookie) && json_last_error() === JSON_ERROR_NONE) {
                $data = formData($savedCookie, $fields);
                $message = 'Data cookies dipaparkan.';
            } else {
                $message = 'Data cookies tidak sah.';
                $messageType = 'danger';
            }
        }
    } elseif ($source === 'mysql') {
        try {
            $connection = connectDatabase();
            $result = mysqli_query(
                $connection,
                'SELECT name, ic, email, age, gender, `position`, address, address2
                 FROM applications ORDER BY id ASC LIMIT 1'
            );
            $row = mysqli_fetch_assoc($result);
            mysqli_free_result($result);
            mysqli_close($connection);

            if (is_array($row)) {
                $data = formData($row, $fields);
                $message = 'Data MySQL dipaparkan.';
            }
        } catch (mysqli_sql_exception $exception) {
            error_log('Database error loading application: ' . $exception->getMessage());
            $message = 'Data MySQL tidak dapat dibaca sekarang.';
            $messageType = 'danger';
        }
    } else {
        $message = 'Pilihan sumber data tidak sah.';
        $messageType = 'danger';
    }

    $_SESSION['view_data'] = $data;
    unset($_SESSION['form_errors']);
    $_SESSION['flash_message'] = array('type' => $messageType, 'text' => $message);
    goBack();
}

$data = formData($_POST, $fields);
$errors = array();
$requiredMessages = array(
    'name' => 'Sila isi nama penuh.',
    'ic' => 'Sila isi nombor kad pengenalan.',
    'email' => 'Sila isi alamat e-mel.',
    'age' => 'Sila isi umur.',
    'gender' => 'Sila pilih jantina.',
    'position' => 'Sila pilih jawatan.',
    'address' => 'Sila isi alamat.',
    'address2' => 'Sila isi alamat kedua.'
);

foreach ($requiredMessages as $field => $text) {
    if ($data[$field] === '') {
        $errors[$field] = $text;
    }
}
if ($data['ic'] !== '' && !ctype_digit($data['ic'])) {
    $errors['ic'] = 'Nombor kad pengenalan mestilah angka semata-mata.';
} elseif ($data['ic'] !== '' && strlen($data['ic']) !== 12) {
    $errors['ic'] = 'Nombor kad pengenalan mestilah 12 digit.';
}
if ($data['email'] !== '' && filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false) {
    $errors['email'] = 'Alamat e-mel tidak lengkap atau tidak sah.';
}
if ($data['age'] !== '' && !ctype_digit($data['age'])) {
    $errors['age'] = 'Umur mestilah angka sahaja.';
} elseif ($data['age'] !== '' && ((int) $data['age'] < 0 || (int) $data['age'] > 255)) {
    $errors['age'] = 'Umur mestilah antara 0 hingga 255.';
}
if ($data['gender'] !== '' && !in_array($data['gender'], array('male', 'female'), true)) {
    $errors['gender'] = 'Sila pilih jantina yang sah.';
}
if ($data['position'] !== '' && !in_array($data['position'], array('chef', 'Waiter', 'manager'), true)) {
    $errors['position'] = 'Sila pilih jawatan yang sah.';
}

if ($errors) {
    $_SESSION['form_data'] = $data;
    $_SESSION['form_errors'] = $errors;
    goBack();
}

$cookieValue = json_encode($data);
if ($cookieValue === false) {
    $_SESSION['form_data'] = $data;
    $_SESSION['flash_message'] = array('type' => 'danger', 'text' => 'Data borang tidak dapat diproses.');
    goBack();
}

try {
    $connection = connectDatabase();
    $result = mysqli_query($connection, 'SELECT id FROM applications ORDER BY id ASC LIMIT 1');
    $existing = mysqli_fetch_assoc($result);
    mysqli_free_result($result);
    $age = (int) $data['age'];

    if ($existing) {
        $statement = mysqli_prepare(
            $connection,
            'UPDATE applications SET name=?, ic=?, email=?, age=?, gender=?, `position`=?, address=?, address2=? WHERE id=?'
        );
        $id = (int) $existing['id'];
        mysqli_stmt_bind_param($statement, 'sssissssi', $data['name'], $data['ic'], $data['email'], $age, $data['gender'], $data['position'], $data['address'], $data['address2'], $id);
    } else {
        $statement = mysqli_prepare(
            $connection,
            'INSERT INTO applications (name, ic, email, age, gender, `position`, address, address2) VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        mysqli_stmt_bind_param($statement, 'sssissss', $data['name'], $data['ic'], $data['email'], $age, $data['gender'], $data['position'], $data['address'], $data['address2']);
    }

    mysqli_stmt_execute($statement);
    mysqli_stmt_close($statement);
    mysqli_close($connection);

    $_SESSION['form_data'] = $data;
    unset($_SESSION['form_errors']);
    $_SESSION['flash_message'] = array('type' => 'success', 'text' => 'Permohonan berjaya disimpan.');
    $secureCookie = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    if (!setcookie('application_data', $cookieValue, time() + 120, '/', '', $secureCookie, true)) {
        error_log('Could not set application data cookie.');
        $_SESSION['flash_message'] = array('type' => 'danger', 'text' => 'MySQL dan session disimpan, tetapi cookies gagal disimpan.');
    }
} catch (mysqli_sql_exception $exception) {
    error_log('Database error saving application: ' . $exception->getMessage());
    $_SESSION['form_data'] = $data;
    $_SESSION['flash_message'] = array('type' => 'danger', 'text' => 'Permohonan tidak dapat disimpan ke MySQL sekarang.');
}

goBack();
