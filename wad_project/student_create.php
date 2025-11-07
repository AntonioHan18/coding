<?php require("./template/header.php"); ?>
<?php include("./template/sidebar.php"); ?>


<?php
// connect mysql
$conn = mysqli_connect("localhost", "root", "password", "wad_school");


if (!$conn) {
    die(mysqli_connect_errno());
}
?>


<section class="bg-gray-100 p-10 rounded-lg">


<ol class="flex items-center whitespace-nowrap " aria-label="Breadcrumb">




    <li class="inline-flex items-center text-sm font-semibold text-gray-800 truncate dark:text-gray-200" aria-current="page">
        Manage Student
    </li>
</ol>


<hr class=" border-gray-300 my-4">


<form action="./student_store.php" method="post">
 <div class="flex flex-col w-1/2 gap-3 mb-8">
        <div class="mt-2">
            <label for="input-label" class="block text-sm font-medium mb-2 dark:text-white">Student Name</label>
            <input class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-slate-900 dark:border-gray-700 dark:text-gray-400 dark:focus:ring-gray-600" placeholder="Student Name" type="text" name="name" required>
        <div>
        <div class="mt-2">
            <label for="input-label" class="block text-sm font-medium mb-2 dark:text-white">Student Email</label>
            <input class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-slate-900 dark:border-gray-700 dark:text-gray-400 dark:focus:ring-gray-600" placeholder="Student Email" type="email" name="email" required>
        <div>
        <div class="mt-2">
            <label for="input-label" class="block text-sm font-medium mb-2 dark:text-white">Student Phone Number</label>
            <input class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-slate-900 dark:border-gray-700 dark:text-gray-400 dark:focus:ring-gray-600" placeholder="Student Phone Number" type="text" name="phone" required>
        <div>
        <div class="mt-2">
            <label for="input-label" class="block text-sm font-medium mb-2 dark:text-white">Select Course </label>
            <select name="batch_id" class="py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 disabled:opacity-50 disabled:pointer-events-none sm:p-4 ">
                <?php  $sql = "SELECT * FROM batches";

                    $query = mysqli_query($conn,$sql);

                    if(!$query){
                        die(mysqli_error());
                    }

                    while($row=mysqli_fetch_assoc($query)):
                    ?>
                <option value="<?= $row["id"] ?>"><?= $row["name"] ?></option>
                <?php endwhile ?>
            </select>
        <div>
        <div class="mt-2">
            <label for="input-label" class="block text-sm font-medium mb-2 dark:text-white">Select Batch </label>
            <select name="course_id" class="py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 disabled:opacity-50 disabled:pointer-events-none sm:p-4 ">
                <?php  $sql = "SELECT * FROM courses";

                    $query = mysqli_query($conn,$sql);

                    if(!$query){
                        die(mysqli_error());
                    }

                    while($row=mysqli_fetch_assoc($query)):
                    ?>
                <option value="<?= $row["id"] ?>"><?= $row["title"] ?></option>
                <?php endwhile ?>
            </select>
        <div>
        <button class="py-3 mt-2 px-4 inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600">
            Create Student
        </button>
    </div>
</form>
</section>
