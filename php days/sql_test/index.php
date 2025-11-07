<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<h1>Mobile Phone Order List</h1>

<form action="./create.php" method="post">

    <label for="">Brand</label>
    <input type="text" name="brand" id="brand" required><br><br>

    <label for="">Model</label>
    <input type="text" name="model" id="model" required><br><br>

    <label for="">Price</label>
    <input type="number" name="price" id="price" required><br><br>

    <button type="submit">Order</button>

</form>
    
</body>
</html>