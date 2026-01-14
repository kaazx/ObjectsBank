<?php
include 'classes/Account.php';
include 'classes/Customer.php';

$accounts = [
    new Account("20994895", "Savings", 15000),
    new Account("27645598", "Checking", -2500),
    new Account("21533907", "Payroll", 8200),
    new Account("22840746", "Business", 50000)
];

$customer = new Customer("Jolianne", "Salvado", $accounts);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Objects Bank</title>
    <link rel="stylesheet" href="css/styles.css">
</head>

<body>
<div class="container">

    <header>
        <img src="img/logo.png" alt="Bank Logo" width="100" height="500">
    </header>

    <h2><?php echo "NAME: " . $customer->getFullName(); ?></h2>

    <table>
        <tr>
            <th>ACCOUNT NUMBER</th>
            <th>ACCOUNT TYPE</th>
            <th>BALANCE</th>
        </tr>

        <?php foreach ($customer->accounts as $account): ?>
        <tr>
            <td><?php echo $account->number; ?></td>
            <td><?php echo $account->type; ?></td>

            <?php if ($account->balance >= 0): ?>
                <td class="credit">
                    ₱<?php echo number_format($account->balance, 2); ?>
                </td>
            <?php else: ?>
                <td class="overdrawn">
                    ₱<?php echo number_format($account->balance, 2); ?>
                </td>
            <?php endif; ?>
        </tr>
        <?php endforeach; ?>
    </table>

</div>
</body>
</html>