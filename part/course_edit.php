<?php require("./template/header.php"); ?>
<?php include("./template/sidebar.php"); ?>

<?php 

$conn = mysqli_connect("localhost", "HHZ", "asdffdsa", "wad_crud");

if (!$conn) {
    die("Connection failed: " .mysqli_connect_error());
}
$id = $_GET['row_id'];
$sql = "SELECT * FROM courses where id = $id";
$query = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($query);
?>

<section class=" bg-gray-100 p-10 rounded-lg">

<ol class="flex items-center whitespace-nowrap " aria-label="Breadcrumb">


    <li class=" inline-flex items-center text-sm font-semibold text-gray-850 truncate" aria-current="page">
        Edit Courses
    </li>   
</ol>

<hr class=" border-gray-300 my-4">

<form action="./course_update.php" method="post">
    <table class="w-full border-collapse">
        <tr>
            <td class="py-3 px-4">
                <input type="hidden" value="<?= $row["id"] ?>" name="id" class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none border" required> 
            </td>
        </tr>
        <tr>
            <th class="py-3 px-4 text-left text-sm font-medium text-gray-500">New Course ID</th>
            <td class="py-3 px-4">
                <input value="<?= $row["id"] ?>" class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none border" type="number" name="new_id" required>
            </td>
        </tr>
        <tr>
            <th class="py-3 px-4 text-left text-sm font-medium text-gray-500">Course Title</th>
            <td class="py-3 px-4">
                <input value="<?= $row["title"] ?>" class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none border" type="text" name="title" required>
            </td>
        </tr>
        <tr>
            <th class="py-3 px-4 text-left text-sm font-medium text-gray-500">Course Fees</th>
            <td class="py-3 px-4">
                <input value="<?= $row["fees"] ?>" class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none border" type="number" name="fees" required>
            </td>
        </tr>
        <tr>
            <th class="py-3 px-4 text-left text-sm font-medium text-gray-500">Course Content</th>
            <td class="py-3 px-4">
                <input value="<?= $row["content"] ?>" class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none border" type="text" name="content" required>
            </td>
        </tr>
        <tr>
            <td colspan="2" class="py-3 px-4 text-right">
                <button class="py-3 px-4 inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border-transparent bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none">Update</button>
            </td>
        </tr>
    </table>
</form>