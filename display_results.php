
<?php

// Get form data
$investment = trim($_POST['investment'] ?? '');
$interest_rate = trim($_POST['interest_rate'] ?? '');
$years = trim($_POST['years'] ?? '');

$error_message = '';

// Validate investment
if ($investment === '') {
    $error_message = 'Investment is a required field.';
} elseif (!is_numeric($investment)) {
    $error_message = 'Investment must be a valid number.';
} elseif ((float)$investment <= 0) {
    $error_message = 'Investment must be greater than zero.';
}

// Validate interest rate
elseif ($interest_rate === '') {
    $error_message = 'Interest rate is a required field.';
} elseif (!is_numeric($interest_rate)) {
    $error_message = 'Interest rate must be a valid number.';
} elseif ((float)$interest_rate <= 0) {
    $error_message = 'Interest rate must be greater than zero.';
} elseif ((float)$interest_rate > 15) {
    $error_message = 'Interest rate must not exceed 15.';
}

// Validate years
elseif ($years === '') {
    $error_message = 'Years is a required field.';
} elseif (!is_numeric($years)) {
    $error_message = 'Years must be a valid number.';
} elseif ((float)$years <= 0) {
    $error_message = 'Years must be greater than zero.';
} elseif ((float)$years > 50 || (float)$years != (int)$years) {
    $error_message = 'Years must not exceed 50.';
}

// If errors exist, return to index
if ($error_message !== '') {
    include('index.php');
    exit();
}

// Convert values
$investment = (float)$investment;
$interest_rate = (float)$interest_rate;
$years = (int)$years;

// Calculate future value
$future_value = $investment;

for ($i = 1; $i <= $years; $i++) {
    $future_value = $future_value +
        ($future_value * $interest_rate * 0.01);
}

// Format values
$investment_f = '$' . number_format($investment, 2);
$yearly_rate_f = $interest_rate . '%';
$future_value_f = '$' . number_format($future_value, 2);

// Dynamic date
$today = date('d/m/Y');

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <title>Future Value Calculator</title>
    <link rel="stylesheet" type="text/css" href="main.css"/>
</head>

<body>

<div id="content">

    <h1>Future Value Calculator</h1>

    <label>Investment Amount:</label>
    <span><?php echo $investment_f; ?></span><br />

    <label>Yearly Interest Rate:</label>
    <span><?php echo $yearly_rate_f; ?></span><br />

    <label>Number of Years:</label>
    <span><?php echo $years; ?></span><br />

    <label>Future Value:</label>
    <span><?php echo $future_value_f; ?></span><br />

    <label>Current Date:</label>
    <span><?php echo $today; ?></span><br />

</div>

</body>
</html>
