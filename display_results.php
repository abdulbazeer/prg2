
<?php
$investment = trim($_POST['investment'] ?? '');
$interest_rate = trim($_POST['interest_rate'] ?? '');
$years = trim($_POST['years'] ?? '');

$error_message = '';

if ($investment === '' || !is_numeric($investment) || $investment <= 0) {
    $error_message = 'Investment must be greater than zero.';
} elseif ($interest_rate === '' || !is_numeric($interest_rate) ||
          $interest_rate <= 0 || $interest_rate > 15) {
    $error_message = 'Interest rate must be greater than 0 and not exceed 15.';
} elseif ($years === '' || !is_numeric($years) ||
          $years <= 0 || $years > 50 || (int)$years != $years) {
    $error_message = 'Years must be greater than 0 and not exceed 50.';
}

if ($error_message !== '') {
    include 'index.php';
    exit();
}

$investment = (float)$investment;
$interest_rate = (float)$interest_rate;
$years = (int)$years;

$future_value = $investment *
    pow(1 + $interest_rate / 100, $years);

$future_value_f = '$' . number_format($future_value, 2);
$current_date = date('d/m/Y');
?>

