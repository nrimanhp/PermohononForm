<?php
session_set_cookie_params(
    0,
    '/',
    '',
    isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    true
);
session_start();

function escapeHtml($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$formData = isset($_SESSION['view_data']) && is_array($_SESSION['view_data'])
    ? $_SESSION['view_data']
    : (isset($_SESSION['form_data']) && is_array($_SESSION['form_data'])
        ? $_SESSION['form_data']
        : array());
$errors = isset($_SESSION['form_errors']) && is_array($_SESSION['form_errors'])
    ? $_SESSION['form_errors']
    : array();
$message = isset($_SESSION['flash_message']) ? $_SESSION['flash_message'] : null;
unset($_SESSION['view_data'], $_SESSION['form_errors'], $_SESSION['flash_message']);

function valueFor($formData, $field)
{
    return isset($formData[$field]) && is_scalar($formData[$field])
        ? (string) $formData[$field]
        : '';
}

function fieldError($errors, $field)
{
    if (!isset($errors[$field])) {
        return '';
    }

    return '<div class="text-danger small mt-1">' . escapeHtml($errors[$field]) . '</div>';
}

require 'borang.view.php';
