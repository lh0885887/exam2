<?php

function sqlAllProducts(): string
{
    return "
    SELECT * FROM products
    ";
};

function sqlCustomerInfo(): string
{
    return "
    SELECT c.first_name, c.last_name, t.order_count, t.total_spent

    FROM customers c
    JOIN customer_totals t
    ON c.id = t.customer_id
    ";
};