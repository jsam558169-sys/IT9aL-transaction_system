<?php

// Compute Subtotal
function computeSubtotal($price, $quantity) {
    return $price * $quantity;
}

// Compute Discount (10%)
function computeDiscount($subtotal) {
    if ($subtotal > 1000) {
        return $subtotal * 0.10;
    }
    return 0;
}

// Compute Tax (12% VAT )
function computeTax($amountAfterDiscount) {
    return $amountAfterDiscount * 0.12;
}

// Compute Final Amount
function computeFinalAmount($subtotal, $discount, $tax) {
    return $subtotal - $discount + $tax;
}

// number_format()
function formatCurrency($amount) {
    return number_format($amount, 2);
}

// strtoupper() 
$itemName = strtoupper($_POST["item_name"]);
$price = $_POST["price"];
$quantity = $_POST["quantity"];

// Method Calling
$subtotal = computeSubtotal($price, $quantity);
$discount = computeDiscount($subtotal);
$amountAfterDiscount = $subtotal - $discount;
$tax = computeTax($amountAfterDiscount);
$finalAmount = computeFinalAmount($subtotal, $discount, $tax);

?>

<?php ?>

<!DOCTYPE html>
<html>
<head>
    <title>Transaction Summary</title>
</head>
<body>

<!-- Output --> 
<h2>Transaction Summary</h2>
<p><strong>Item Name:</strong> <?php echo $itemName; ?></p>
<p><strong>Price:</strong> <?php echo formatCurrency($price); ?></p>
<p><strong>Quantity:</strong> <?php echo $quantity; ?></p>
<p><strong>Subtotal:</strong> <?php echo formatCurrency($subtotal); ?></p>
<p><strong>Discount (10%):</strong> <?php echo formatCurrency($discount); ?></p>
<p><strong>Tax (12%):</strong> <?php echo formatCurrency($tax); ?></p>
<p><strong>Final Amount to Pay:</strong> <?php echo formatCurrency($finalAmount); ?></p>

<?php
// strlen()
echo "<br>Total characters in item name: " . strlen($itemName);
?>
</body>
</html>