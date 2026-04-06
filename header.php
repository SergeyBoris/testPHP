<?php
function validateEmail($email) {
    $sanitized = filter_var($email, FILTER_SANITIZE_EMAIL);
    return filter_var($sanitized, FILTER_VALIDATE_EMAIL);
}
function validatePhone($phone) {
    $clean_phone = preg_replace('/[^0-9]/', '', $phone);
    if (strlen($clean_phone) === 10) {
        return '7' . $clean_phone;
    } elseif (strlen($clean_phone) === 11 && ($clean_phone[0] === '7' || $clean_phone[0] === '8')) {
        return $clean_phone[0] === '8' ? '7' . substr($clean_phone, 1) : $clean_phone;
    }
    return false;
}

?>
<!DOCTYPE html>
<html lang="ru">
<style>
    body { font-family: Arial, sans-serif; background: #f4f4f4; }
    .login-form { max-width: 400px; margin: 50px auto; padding: 20px; background: white; border-radius: 8px; }
    .reg-form { max-width: 400px; margin: 50px auto; padding: 20px; background: white; border-radius: 8px; }
    .form-group { margin-bottom: 15px; }
    label { display: block; margin-bottom: 5px; font-weight: bold; }
    input[type="text"], input[type="password"] {
        width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box;
    }
    .error { color: red; font-size: 0.9em; margin-top: 5px; }
    .success {color: green; font-size: 0.9em; margin-top: 5px}
    button { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; width: 100%; }
    button:hover { background: #0056b3; }
</style>
