<?php require("./template/header.php"); ?>
<?php include("./template/sidebar.php"); ?>

<section class=" bg-gray-100 p-10 rounded-lg">

    <form action="./gallery-process.php" method="post" enctype="multipart/form-data">
       
    <label for="upload" class="block text-sm font-medium mb-2 dark:text-white">choose file</label>
    <input type="file" name="upload[]" id="upload" class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-slate-900 dark:border-gray-700 dark:text-gray-400 dark:focus:ring-gray-600">

        <button type="submit" name="upload" class=" w-full mt-5  py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600">
            Upload
        </button>

    </form>

</section>

<?php include("./template/footer.php"); ?>

<?php

// print_r(scandir("photos"));
// print_r(array_diff(scandir("photos"),[".",".."]));
    
$photos = array_diff(scandir("photos"),[".",".."]);
?>

<section class = "columns-3 gap-3 mt-5">
    <?php foreach ($photos as $photo ) :?>
        <img src=" photos/<?= $photo ?>" class="rounded-lg mb-3">
        <?php endforeach; ?>
</section>