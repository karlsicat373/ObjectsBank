<?php
include 'classes/Account.php';
include 'classes/Customer.php';

/* 4 accounts are being made for example transactions*/
$accounts = [
    new Account("20489446", "Checking", -1500),
    new Account("20148896", "Savings", 38000),
    new Account("30177421", "Payroll", 12500),
    new Account("99881233", "Emergency Fund", 500)
];

/* customer object using the customer function*/
$customer = new Customer("Karl", "Sicat", $accounts);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sumicat National Bank</title>
    <link rel="stylesheet" href="style/styles.css">
</head>
<body>

<div class="background"></div>

<div class="center-wrapper">
    <div class="account-card">

        <!-- for the logo -->
        <div class="logo">
            <img src="img/logo.png" alt="Bank Logo">
        </div>

        <!-- holds account -->
        <h1 class="customer-name">
            <?= $customer->getFullName(); ?>
        </h1>

        <!-- for account tables -->
        <table>
            <thead>
                <tr>
                    <th>Account Number</th>
                    <th>Account Type</th>
                    <th>Balance</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($customer->getAccounts() as $account): ?>
                    <tr>
                        <td><?= $account->getAccountNumber(); ?></td>
                        <td><?= $account->getAccountType(); ?></td>
                        <?php if ($account->getBalance() >= 0): ?>
                            <td class="credit">
                                ₱<?= number_format($account->getBalance(), 2); ?>
                            </td>
                        <?php else: ?>
                            <td class="overdrawn">
                                ₱<?= number_format($account->getBalance(), 2); ?>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </div>
</div>

</body>
</html>
