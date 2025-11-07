<?php include("./template/header.php") ?>
<?php require("./template/sidebar.php") ?>

<?php 

$conn = mysqli_connect("localhost","HHZ","asdffdsa","wad_school");
if (!$conn) {
    die("Connection failed: ".mysqli_connect_error());
}

// print_r($_GET);
$id = $_GET["row_id"];


$sql = "SELECT * from gender where id = $id";

$query = mysqli_query($conn,$sql);

if (!$query) {
    die("query failed: ".mysqli_error($conn));
}

$row = mysqli_fetch_assoc($query);
// print_r($row)
?>


<form action="./gender_update.php" method="post">
    <div class=" flex gap-3 mb-8">
        
       <input type="hidden" name="id" value="<?=$row['id'] ?>">
        <label class="py-3 px-4" for="">Gender</label>
        <input class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-slate-900 dark:border-gray-700 dark:text-gray-400 dark:focus:ring-gray-600"
         placeholder="Male Or Female" type="text" name="type" value = <?=$row['type'] ?> required>
        <button class="py-3 px-4 inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600">Add</button>
    </div>
</form>