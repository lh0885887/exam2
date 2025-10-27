<?php

require 'db.php';
require 'functions.php';

$pdo = db();

$sql1 = $pdo->query(sqlAllProducts());
$sql2 = $pdo->query(sqlCustomerInfo());

$result1 = $sql1->fetchAll();
$result2 = $sql2->fetchAll();

// print_r($result1);
// echo "\n";
// print_r($result2);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Index</title>
</head>

<body class="container">
    <h2 class="mt-3" style="color: darkblue;">Products</h2>
    <table class="table">
        <th style="background-color: lightblue;">Name</th>
        <th style="background-color: lightblue;">Price</th>
        <tbody>
            <?php foreach ($result1 as $row) {
                $name = $row['name'];
                $price = $row['price'];

                echo "<tr><td>$name</td><td>$$price</td></tr>";
            };
            ?>
        </tbody>
    </table>

    <h2 style="color: darkblue;">Order Summary</h2>
    <table class="table">
        <th style="background-color: lightblue;">Customer</th>
        <th style="background-color: lightblue;">Orders</th>
        <th style="background-color: lightblue;">Total Spent</th>
        <tbody>
            <?php foreach ($result2 as $row) {
                $customer = $row['last_name'] . ", " . $row['first_name'];
                $orders = $row['order_count'];
                $totals = $row['total_spent'];

                echo "<tr><td>$customer</td><td>$orders</td><td>$totals</td></tr>";
            };
            ?>
        </tbody>
    </table>

    <?php include 'components/footer.php'; ?>
    
</body>

</html>