<!DOCTYPE html>
<html>
<head>
    <title>Transaction Form</title>

    <style>
        body{
            font-family: Arial;
            background:#f4f6f9;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }

        .card{
            background:white;
            padding:30px;
            border-radius:10px;
            width:350px;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
        }

        h2{text-align:center;}

        input{
            width:100%;
            padding:10px;
            margin:10px 0;
            border:1px solid #ccc;
            border-radius:5px;
        }

        button{
            width:100%;
            padding:12px;
            background:#28a745;
            border:none;
            color:white;
            font-weight:bold;
            border-radius:5px;
            cursor:pointer;
        }

        button:hover{ background:#218838; }
    </style>
</head>

<body>

<div class="card">
<h2>Transaction Form</h2>

<form action="prowcess.php" method="POST">
    <label>Item Name</label>
    <input type="text" name="item" required>

    <label>Price</label>
    <input type="number" step="0.01" name="price" required>

    <label>Quantity</label>
    <input type="number" name="qty" required>

    <button type="submit">Process Transaction</button>
</form>
</div>

</body>
</html>