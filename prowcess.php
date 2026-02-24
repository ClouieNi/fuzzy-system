<?php
/* ✅ Prevent direct access */
if($_SERVER["REQUEST_METHOD"] != "POST"){
    echo "Access denied. Please submit the form first.";
    exit();
}

/* ✅ Retrieve POST data */
$item = $_POST['item'];
$price = $_POST['price'];
$qty = $_POST['qty'];

/* ========= FUNCTIONS ========= */

function computeSubtotal($price, $qty){
    return $price * $qty;
}

function computeDiscount($subtotal){
    if($subtotal > 1000){
        return $subtotal * 0.10;
    }
    return 0;
}

function computeTax($amount){
    return $amount * 0.12;
}

function computeFinal($subtotal, $discount, $tax){
    return ($subtotal - $discount) + $tax;
}

function formatCurrency($value){
    return "₱" . number_format($value, 2);
}

/* ========= PROCESS ========= */

$itemUpper = strtoupper($item);
$subtotal = computeSubtotal($price, $qty);
$discount = computeDiscount($subtotal);
$tax = computeTax($subtotal - $discount);
$final = computeFinal($subtotal, $discount, $tax);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Transaction Summary</title>

    <style>
        body{
            font-family: Arial;
            background:#f4f6f9;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }

        .receipt{
            background:white;
            padding:30px;
            border-radius:10px;
            width:380px;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
        }

        h2{ text-align:center; }

        .row{
            display:flex;
            justify-content:space-between;
            margin:8px 0;
        }

        hr{ margin:15px 0; }

        .total{
            font-size:20px;
            font-weight:bold;
            text-align:center;
            color:#28a745;
        }
    </style>
</head>

<body>

<div class="receipt">
<h2>Transaction Receipt</h2>

<div class="row"><span>Item</span><span><?php echo $itemUpper; ?></span></div>
<div class="row"><span>Price</span><span><?php echo formatCurrency($price); ?></span></div>
<div class="row"><span>Qty</span><span><?php echo $qty; ?></span></div>

<hr>

<div class="row"><span>Subtotal</span><span><?php echo formatCurrency($subtotal); ?></span></div>
<div class="row"><span>Discount</span><span><?php echo formatCurrency($discount); ?></span></div>
<div class="row"><span>Tax</span><span><?php echo formatCurrency($tax); ?></span></div>

<hr>

<div class="total">Final: <?php echo formatCurrency($final); ?></div>

</div>

</body>
</html>