
<?php
$investment = filter_input(INPUT_POST, 'investment', FILTER_VALIDATE_FLOAT);
$interest_rate = filter_input(INPUT_POST, 'interest_rate', FILTER_VALIDATE_FLOAT);
$years = filter_input(INPUT_POST, 'years', FILTER_VALIDATE_INT);

$error_message = '';

if ($investment === false || $investment === null || $investment <= 0) {
    $error_message = 'Investment must be greater than zero.';
} elseif ($interest_rate === false || $interest_rate === null ||
          $interest_rate <= 0 || $interest_rate > 15) {
    $error_message = 'Interest rate must be greater than 0 and not exceed 15.';
} elseif ($years === false || $years === null ||
          $years <= 0 || $years > 50) {
    $error_message = 'Years must be greater than 0 and not exceed 50.';
}

if ($error_message !== '') {
    include 'index.php';
    exit();
}

$future_value = $investment *
    pow(1 + $interest_rate / 100, $years);

$future_value_f = '$' . number_format($future_value, 2);
$current_date = date('d/m/Y');
?>

<!DOCTYPE html>
<html>
<head>
    <title>Future Value Calculator - Results</title>
    <link rel="stylesheet" type="text/css" href="main.css"/>
</head>
<body>
    <div id="content">
        <h1>Future Value Calculator</h1>

        <label>Investment Amount:</label>
        <span><?php echo '$' . number_format($investment, 2); ?></span><br/>

        <label>Yearly Interest Rate:</label>
        <span><?php echo $interest_rate . '%'; ?></span><br/>

        <label>Number of Years:</label>
        <span><?php echo $years; ?></span><br/>

        <label>Future Value:</label>
        <span><?php echo $future_value_f; ?></span><br/>

        <label>Current Date:</label>
        <span><?php echo $current_date; ?></span><br/>
    </div>
</body>
</html>
