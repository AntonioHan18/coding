<?php require("./template/header.php"); ?>
<?php include("./template/sidebar.php"); ?>


<?php
// connect mysql
$conn = mysqli_connect("localhost","HHZ","asdffdsa","wad_school");


if (!$conn) {
    die(mysqli_connect_errno());
}

$id=$_GET["row_id"];

$sql = "SELECT * FROM batches WHERE id=$id";

    // run query
    $query = mysqli_query($conn,$sql);

    $row=mysqli_fetch_assoc($query);

?>


<section class="bg-gray-100 p-10 rounded-lg">


<ol class="flex items-center whitespace-nowrap " aria-label="Breadcrumb">




    <li class="inline-flex items-center text-sm font-semibold text-gray-800 truncate dark:text-gray-200" aria-current="page">
        Manage Batches
    </li>
</ol>


<hr class=" border-gray-300 my-4">




<form action=".//batch_update.php" method="post">
    <input type="hidden" name="row_id" value="<?= $row['id'] ?>" />
 <div class="flex flex-col w-1/2 gap-3 mb-8">
        <div class="">
            <label for="input-label" class="block text-sm font-medium mb-2 dark:text-white">Batch Name</label>
            <input class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-slate-900 dark:border-gray-700 dark:text-gray-400 dark:focus:ring-gray-600" 
            value="<?= $row['name'] ?>" placeholder="Batch Name" type="text" name="name" required>
        <div>
        <div class="mt-2">
            <label for="input-label" class="block text-sm font-medium mb-2 dark:text-white">Select Courses </label>
            <select name="course_id" class="py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 disabled:opacity-50 disabled:pointer-events-none sm:p-4 ">
              
              <?php  $sql = "SELECT * FROM courses";

                    $query = mysqli_query($conn,$sql);

                    if(!$query){
                        die(mysqli_error());
                    }

                    while($course=mysqli_fetch_assoc($query)):
                    ?>
                <option value="<?= $course["id"] ?>" <?= $course["id"] == $row["course_id"] ? 'h': '' ?>><?= $course["title"] ?></option>
                <?php endwhile ?>
            </select>
        <div;>
        <div class="mt-2">
            <label for="input-label" class="block text-sm font-medium mb-2 dark:text-white">Start Date</label>
            <input class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-slate-900 dark:border-gray-700 dark:text-gray-400 dark:focus:ring-gray-600" 
            value="<?= $row["start_date"] ?>" placeholder="Start Date" type="date" name="start_date" required>
        <div>
        <div class="mt-2">
            <label for="input-label" class="block text-sm font-medium mb-2 dark:text-white">Start Time</label>
            <input class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-slate-900 dark:border-gray-700 dark:text-gray-400 dark:focus:ring-gray-600" 
            value="<?= $row["start_time"] ?>" placeholder="Start Time" type="time" name="start_time" required>
        <div>
        <div class="mt-2">
            <label for="input-label" class="block text-sm font-medium mb-2 dark:text-white">End Time</label>
            <input class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-slate-900 dark:border-gray-700 dark:text-gray-400 dark:focus:ring-gray-600" 
            value="<?= $row["end_time"] ?>" placeholder="End Time" type="time" name="end_time" required>
        <div>
        <div class="mt-2">
            <label for="input-label" class="block text-sm font-medium mb-2 dark:text-white">Student Limit</label>
            <input class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-slate-900 dark:border-gray-700 dark:text-gray-400 dark:focus:ring-gray-600" 
            value="<?= $row["student_limit"] ?>" placeholder="Student Limit" type="number" name="student_limit" required>
        <div>
        <div class="mt-2">
            <label for="input-label" class="block text-sm font-medium mb-2 dark:text-white">Register Open</label>
            <input class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-slate-900 dark:border-gray-700 dark:text-gray-400 dark:focus:ring-gray-600" id="hs-default-checkbox" 
            <?= $row["is_register_open"] == 1 ? 'checked':'' ?>  value=1 placeholder="Register Open" type="checkbox" name="is_register_open">
        <div>
        <button class="py-3 mt-2 px-4 inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600">
            Update Batch
        </button>
    </div>
</form>
</section>
