
<?php

// Get data from form
$investment = $_POST['investment'] ?? '';
$interest_rate = $_POST['interest_rate'] ?? '';
$years = $_POST['years'] ?? '';

$error_message = '';

// Validate investment
if (trim($investment) === '') {
    $error_message = 'Investment is a required field.';
}
elseif (!is_numeric($investment)) {
    $error_message = 'Investment must be a valid number.';
}
elseif ((float)$investment <= 0) {
    $error_message = 'Investment must be greater than zero.';
}

// Validate interest rate
elseif (trim($interest_rate) === '' ||
        !is_numeric($interest_rate) ||
        (float)$interest_rate <= 0 ||
        (float)$interest_rate > 15) {

    $error_message = 'Rate must be greater than zero and less than or equal to 15.';
}

// Validate years
elseif (trim($years) === '' ||
        !is_numeric($years) ||
        (float)$years <= 0 ||
        (float)$years > 50 ||
        (float)$years != (int)$years) {

    $error_message = 'Years must be greater than zero and less than or equal to 50.';
}

// If error exists, return to index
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

// Dynamic current date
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

        <p>
            This calculation was done on <?php echo date('d/m/Y'); ?>.
        </p>

    </div>

</body>
</html>
