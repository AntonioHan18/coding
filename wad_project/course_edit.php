<?php require("./template/header.php"); ?>
<?php include("./template/sidebar.php"); ?>


<section class=" bg-gray-100 p-10 rounded-lg">


<ol class="flex items-center whitespace-nowrap " aria-label="Breadcrumb">




    <li class="inline-flex items-center text-sm font-semibold text-gray-800 truncate dark:text-gray-200" aria-current="page">
        Manage Courses
    </li>
</ol>


<hr class=" border-gray-300 my-4">

<?php 
$conn = mysqli_connect("localhost","HHZ","asdffdsa","wad_school");

if (!$conn) {
    die(mysqli_connect_errno());
}

$id= $_GET['row_id'];

$sql = "SELECT * FROM courses WHERE id=$id";

$query = mysqli_query($conn,$sql);  

$row = mysqli_fetch_assoc($query);

?>

<form action="./course_update.php" method="post">
    <div class="flex gap-3 mb-8">
        <input type="hidden" name="id" value="<?= $row['id'] ?>" />
        <input class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-slate-900 dark:border-gray-700 dark:text-gray-400 dark:focus:ring-gray-600" placeholder="Course Title" type="text" value="<?= $row['title'] ?>" name="title" required/>
        <input class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-slate-900 dark:border-gray-700 dark:text-gray-400 dark:focus:ring-gray-600" placeholder="Course Fees" type="number" value="<?= $row['fees'] ?>" name="fees" required/>
        <input class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-slate-900 dark:border-gray-700 dark:text-gray-400 dark:focus:ring-gray-600" placeholder="Course Content" type="text" value="<?= $row['content'] ?>" name="content" required/>
        <button class="py-3 px-4 inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600">Update</button>
    </div>
</form>

<?php include('./template/footer.php') ?>