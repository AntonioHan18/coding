<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
<style> 
.flex-container { display: flex; align-items: flex-start; /* Aligns items at the start of the container */ gap: 20px; /* Adjusts the space between the forms */ }
 .form-container { display: flex; flex-direction: column; gap: 10px; /* Adjusts the space between the input elements */ }
 </style>

</head>
<body>

<div class="flex-container">
<form action="./save.php" method="post" class="form-container" >
    <label for="name">Fruit</label>
    <input type="text" name="name">

    <label for="price">price</label>
    <input type="number" name="price">

    <label for="stock">stock</label>
    <input type="text" name="stock">

    <button  type = "submit">ADD</button>    
</form>
    
<form action="list.php" method="post" style="margin-top: 12%;" ><button type="submit">Fruit List</button></form>

</div>


</body>
</html>