<?php require("./template/header.php"); ?>
<?php include("./template/sidebar.php"); ?>

<?php 

$conn = mysqli_connect("localhost", "HHZ", "asdffdsa", "wad_school");

if (!$conn) {
    die("Connection failed: " .mysqli_connect_error());
}

$id = $_GET['row_id'];

$sql = "SELECT * FROM students WHERE id = $id";
$query = mysqli_query($conn,$sql);

$row = mysqli_fetch_array($query);
// print_r($row);


?>

<section class=" bg-gray-100 p-10 rounded-lg">

<ol class="flex items-center whitespace-nowrap " aria-label="Breadcrumb">


    <li class="inline-flex items-center text-sm font-semibold text-gray-850 truncate dark:text-gray-200" aria-current="page">
        Edit Student
    </li>   
</ol>


<hr class=" border-gray-300 my-4">  


<form action="./student_update.php" method="post">
    <div class="flex flex-col w-1/2 gap-3 mb-8">
        
    <div class="mt-2">
    <label for="input-label" class="block text-sm font-medium mb-2 dark:text-white">Student Name</label>
    <input class="py-3 px-4 block w-full border border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-slate-900 dark:border-gray-700 dark:text-gray-400 dark:focus:ring-gray-600" 
    value="<?= $row['name'] ?>"  placeholder="Student Name" type="text" name="name" required>
    </div>

    <div class="mt-2">
    <label for="input-label" class="block text-sm font-medium mb-2 dark:text-white">Student Email</label>
    <input class="py-3 px-4 block w-full border border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-slate-900 dark:border-gray-700 dark:text-gray-400 dark:focus:ring-gray-600" 
     value="<?= $row['email'] ?>" placeholder="Student Email" type="email" name="email" required>
    </div>

    <div class="mt-2">
    <label for="input-label" class="block text-sm font-medium mb-2 dark:text-white">Student Phone number</label>
    <input class="py-3 px-4 block w-full border border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-slate-900 dark:border-gray-700 dark:text-gray-400 dark:focus:ring-gray-600"
    value="<?= $row['phone'] ?>" placeholder="Student Phone Number" type="text" name="phone" required>
    </div>

    <div class="mt-2">
    <label for="input-label" class="block text-sm font-medium mb-2 dark:text-white">Select Courses</label>
    <select name="course_id" id="" class=" py-3 px-4 pe-9 block w-full border border-gray-200 rounded-lg text-sm focus:border-blue-500 *: ">

    <?php

    $sql = "SELECT * FROM courses ";

    $query = mysqli_query($conn,$sql);

    if (!$query) {
            die("query failed :".mysqli_errno($conn));
    }

    while ( $course = mysqli_fetch_assoc($query)):
    ?>

        <option value="<?= $row["id"] ?>" <?= $row['course_id'] == $course['id'] ? 'selected' : '' ?>  >
        <?= $course['title'] ?> 

        </option>

    <?php endwhile; ?>

    </select>
    </div>

    <div class="mt-2">
    <label for="input-label" class="block text-sm font-medium mb-2 dark:text-white">Select Batch</label>
    <select name="batch_id" id="" class=" py-3 px-4 pe-9 block w-full border border-gray-200 rounded-lg text-sm focus:border-blue-500 *: ">

    <?php

    $sql = "SELECT * FROM batches ";

    $query = mysqli_query($conn,$sql);

    if (!$query) {
            die("query failed :".mysqli_errno($conn));
    }

    while ( $batch = mysqli_fetch_assoc($query)):
    ?>

    <option value="<?= $row['id']?>" <?= $batch['id'] == $row['batch_id'] ? 'selected' : '' ?> > 
        <?= $batch['name'] ?>
    </option> 

    <?php endwhile; ?>

    </select>
        <div>

        <button class="py-3 mt-2 px-4 inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600">
            Update
        </button>
    </div>
</form>
</section>

