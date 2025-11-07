<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    
</head>

<body>

<form action="/process.php" method="Post">

<label for="">Name</label>
<input type="text" name="name"><br><br>

<label for="">Phone Number</label>
<input type="number" name="number"><br><br>

<label for="">Email</label>
<input type="text" name="email" ><br><br>

<label for="">Address</label>
<input type="text" name="address"><br><br>

<label for="">Gender</label><br><br>
<input type="radio" name="gender" id="male" value="Male">
<label for="male">Male</label>
<input type="radio" name="gender" id="female" value="Female">
<label for="female">Female</label><br><br>

<label for="">Courses</label><br><br>
<input type="checkbox" name="courses[]" id="swd" value="swd" >
<label for="swd">SWD</label>
<input type="checkbox" name="courses[]" id="wad" value="wad">
<label for="wad">WAD</label>
<input type="checkbox" name="courses[]" id="pud" value="pud">
<label for="pud">PUD</label><br><br>

<label for="">Select Programming Language</label><br><br>
<select name="language" id="">
    
    <option value="Javascript">Javascript</option>
    <option value="PHP">PHP</option>
    <option value="Java">Java</option>

</select><br><br>

<button>Submit</button>

</form>

</body>
</html>