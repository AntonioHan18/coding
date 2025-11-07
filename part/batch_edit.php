<?php require("./template/header.php"); ?>
<?php include("./template/sidebar.php"); ?>

<?php 

$conn = mysqli_connect("localhost", "HHZ", "asdffdsa", "wad_crud");

if (!$conn) {
    die("Connection failed: " .mysqli_connect_error());
}
// print_r($_GET);
$id = $_GET["row_id"];
$sql = "SELECT * FROM batches where id = $id";
$query = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($query);
// print_r($row["is_register_open"])

?>

<section class=" bg-gray-100 p-10 rounded-lg">

<ol class="flex items-center whitespace-nowrap " aria-label="Breadcrumb">


    <li class=" inline-flex items-center text-sm font-semibold text-gray-850 truncate" aria-current="page">
        Edit Batches
    </li>   
</ol>

<hr class=" border-gray-300 my-4">

<form action="./batch_update.php" method="post">
<div class="flex flex-col w-1/2 gap-3 mb-8">

<input type="hidden" value="<?= $row["id"] ?> " name="row_id">
    
<div class="">
  <label for="input-label" class="block text-sm font-medium mb-2">Batch Name</label>
  <input type="type" id="input-label" class="py-3 px-4 block w-full border border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none" 
  placeholder="Batch Name" name = "name" required value="<?=$row['name']?>" >
</div>
   
<div class="mt-2">
  <label for="input-label" class="block text-sm font-medium mb-2">Select Courses</label>
  <select name="course_id" id="" class="py-3 px-4 pe-9 block w-full border border-gray-300 rounded-lg text-sm focus:border-blue-500">
  <?php

    $sql = "SELECT * FROM courses";
    $query = mysqli_query($conn,$sql);
    if (!$query) {
      die("query failed :".mysqli_errno($conn));
    }

    while($course = mysqli_fetch_assoc($query)):

  ?>
  <option value="<?= $course['id'] ?> " <?= $row['course_id'] == $course['id'] ? "selected" : "" ?> > <?= $course['title'] ?> </option>
  <?php endwhile;?>
</div>
</select>
       
<div class="mt-2 ">
  <label for="input-label" class="block text-sm font-medium mb-2">Start Date</label>
  <input type="date" id="input-label" class="py-3 px-4 block w-full border border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none " 
  placeholder="Start Date" name = "start_date" required value="<?= $row['start_date']?>" >
</div>
      
<div class="mt-2">
  <label for="input-label" class="block text-sm font-medium mb-2">Start Time</label>
  <input type="time" id="input-label" class="py-3 px-4 block w-full border border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none" 
  placeholder="Start Time" name = "start_time" required value="<?php echo $row['start_time'] ?>" >
</div>
      
<div class="mt-2">
  <label for="input-label" class="block text-sm font-medium mb-2">End Time</label>
  <input type="time" id="input-label" class="py-3 px-4 block w-full border border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none" 
  placeholder="End Time" name = "end_time" required value="<?= $row['end_time'] ?>" >
</div>
      
<div class="mt-2">
  <label for="input-label" class="block text-sm font-medium mb-2">Student Limit</label>
  <input type="number" id="input-label" class="py-3 px-4 block w-full border border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none" 
  placeholder="Student Limit" name = "student_limit" required value="<?= $row["student_limit"] ?>" >
</div>

<div class="grid space-y-2 my-4">
<input type="hidden" name="is_register_open" value="0">

  <label for="hs-vertical-checkbox-in-form" class="max-w-xs flex p-3 w-full bg-gray border border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500">
    <input type="checkbox" name="is_register_open" <?= $row["is_register_open"] == 1 ? "checked" : "" ?> value="1"  class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none" id="hs-vertical-checkbox-in-form">
    <span class="text-sm text-gray-500 ms-3">Register Open</span>
  </label>

</div>

 <button class="py-3 px-4 inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none ">
  Update Batch
</button>
 
</div>

</form>
</section>