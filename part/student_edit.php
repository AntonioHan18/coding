<?php require("./template/header.php"); ?>
<?php include("./template/sidebar.php"); ?>

<?php 

$conn = mysqli_connect("localhost", "HHZ", "asdffdsa", "wad_crud");

if (!$conn) {
    die("Connection failed: " .mysqli_connect_error());
}

$id = $_GET['row_id'];
$sql = "SELECT * FROM students where id = $id ";
$query = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($query);
// print_r($row);
?>

<section class=" bg-gray-100 p-10 rounded-lg">

<ol class="flex items-center whitespace-nowrap " aria-label="Breadcrumb">


    <li class=" inline-flex items-center text-sm font-semibold text-gray-850 truncate" aria-current="page">
        Edit Students
    </li>   
</ol>

<hr class=" border-gray-300 my-4">

<form action="./student_update.php" method="post">
<div class="flex flex-col w-1/2 gap-3 mb-8">

<input type="hidden" name="id" value="<?= $row['id'] ?>" />

<div class="">
  <label for="input-label" class="block text-sm font-medium mb-2">Student Name</label>
  <input type="type" id="input-label" class="py-3 px-4 block w-full border border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none" 
  placeholder="Student Name" name = "name" required value="<?= $row['name'] ?>" >
</div>
 
<div class="">
  <label for="input-label" class="block text-sm font-medium mb-2"> Email </label>
  <input type="email" id="input-label" class="py-3 px-4 block w-full border border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none" 
  placeholder="Email" name = "email" required value="<?= $row['email'] ?>"  >
</div>
 
<div class="">
  <label for="input-label" class="block text-sm font-medium mb-2"> Phone Number </label>
  <input type="number" id="input-label" class="py-3 px-4 block w-full border border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none" 
  placeholder="Phone Number " name = "phone" required value="<?= $row['phone'] ?>"  >
</div>
 
<div class="mt-2">
  <label for="input-label" class="block text-sm font-medium mb-2">Select Courses</label>
  <select name="course_id" id="" class="py-3 px-4 pe-9 block w-full border border-gray-300 rounded-lg text-sm focus:border-blue-500">

  <?php
    $sql = "SELECT * FROM courses";
    $query = mysqli_query($conn,$sql);
    while($course = mysqli_fetch_assoc($query)):
  ?>
    <option value="<?= $course['id'] ?> " <?= $course['id'] == $row['course_id'] ? 'selected' : "" ?> > 
         <?= $course["title"] ?> </option>
  <?php endwhile ?>
  </select>
<!--  -->
  
<div class="mt-2 ">
  <label for="input-label" class="block text-sm font-medium mb-2">Select Batches</label>
  <select name="batch_id" id="" class="py-3 px-4 pe-9 block w-full border border-gray-300 rounded-lg text-sm focus:border-blue-500">

  <?php
    $sql = "SELECT * FROM batches";
    $query = mysqli_query($conn,$sql);
    while($batch = mysqli_fetch_assoc($query)):
  ?>
    <option value="<?= $batch['id'] ?>" <?= $batch['id'] == $row['batch_id'] ? "selected" : '' ?> >
         <?= $batch["name"] ?> </option>
  <?php endwhile ?>
  </select>

 <button class="mt-5 py-3 px-4 inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none ">
  Create Batch
</button>
 
</div>

</form>
</section>