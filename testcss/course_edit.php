<?php include("./template/header.php") ?>
<?php require("./template/sidebar.php") ?>

<?php 

$conn = mysqli_connect("localhost", "HHZ", "asdffdsa", "wad_school");

if (!$conn) {
    die("Connection failed: " .mysqli_connect_error());
}

?>

<section class=" bg-gray-100 p-10 rounded-lg">

<ol class="flex items-center whitespace-nowrap " aria-label="Breadcrumb">


    <li class="inline-flex items-center text-sm font-semibold text-gray-850 truncate dark:text-gray-200" aria-current="page">
        Manage Courses
    </li>
</ol>

<hr class=" border-gray-300 my-4">

<?php 

    $id = $_GET['row_id'];

    $sql = "SELECT * FROM courses Where id= $id";
    $query = mysqli_query($conn,$sql);
    if(!$query){
        die(mysqli_error($conn));
    }
    
    $row = mysqli_fetch_assoc($query);
?>
          
<form action="./course_update.php" method="post">
    <table class="w-full border-collapse">
        <tr>
            <th class="py-3 px-4 text-left text-sm font-medium text-gray-500"></th>
            <td class="py-3 px-4">
                <input type="hidden" value="<?= $row["id"] ?>" name="id">
            </td>
        </tr>
        <tr>
            <th class="py-3 px-4 text-left text-sm font-medium text-gray-500">Course Title</th>
            <td class="py-3 px-4">
                <input value="<?= $row["title"] ?>" class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-slate-900 dark:border-gray-700 dark:text-gray-400 dark:focus:ring-gray-600" type="text" name="title" required>
            </td>
        </tr>
        <tr>
            <th class="py-3 px-4 text-left text-sm font-medium text-gray-500">Course Fees</th>
            <td class="py-3 px-4">
                <input value="<?= $row["fees"] ?>" class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-slate-900 dark:border-gray-700 dark:text-gray-400 dark:focus:ring-gray-600" type="number" name="fees" required>
            </td>
        </tr>
        <tr>
            <th class="py-3 px-4 text-left text-sm font-medium text-gray-500">Course Content</th>
            <td class="py-3 px-4">
                <input value="<?= $row["content"] ?>" class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-slate-900 dark:border-gray-700 dark:text-gray-400 dark:focus:ring-gray-600" type="text" name="content" required>
            </td>
        </tr>
        <tr>
            <td colspan="2" class="py-3 px-4 text-right">
                <button class="py-3 px-4 inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600">Update</button>
            </td>
        </tr>
    </table>
</form>
<?php include('./template/footer.php') ?>