<?php include("./template/header.php") ?>
<?php require("./template/sidebar.php") ?>

<?php 

$conn = mysqli_connect("localhost","HHZ","asdffdsa","wad_school");
if (!$conn) {
    die("Connection failed: ".mysqli_connect_error());
}

// print_r($_GET);
$id = $_GET['row_id'];

$sql = "SELECT * FROM nationality where id = $id";

$query = mysqli_query($conn,$sql);

$row = mysqli_fetch_assoc($query);

// print_r($row);

?>

<section class=" bg-gray-100 p-10 rounded-lg">

<ol class="flex items-center whitespace-nowrap " aria-label="Breadcrumb">


    <li class="inline-flex items-center text-sm font-semibold text-gray-850 truncate dark:text-gray-200" aria-current="page">
        Edit Nationality
    </li>
</ol>

<hr class=" border-gray-300 my-4">

<form action="./nationality_update.php" method="post">
    <div class="flex gap-3 mb-8">
        <input type="hidden" name="id" value="<?=$row['id'] ?>">
        <label for="" class="px-4 py-3">Nation</label>
        <input type="text" class="px-4 py-3 block w-full border border-gray-400 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
        name="nation" value="<?= $row['nation'] ?>" placeholder="Your Nationality" required>

        <label for="" class="px-4 py-3"> Code</label>
        <input type="text" class="px-4 py-3 block w-full border border-gray-400 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
        name="code" value="<?= $row['code'] ?>" placeholder="Nation Code" required>

        <button class="px-4 py-3 inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 disabled:pointer-events-none disabled:opacity-50 ">Update</button>

    </div>
</form>

