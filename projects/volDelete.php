

<?php include("./template/header.php"); ?>
<?php include("./template/sidebar.php"); ?>

<section class=" bg-gray-100 p-10 rounded-lg">

    <ol class="flex items-center whitespace-nowrap " aria-label="Breadcrumb">
        <li class="inline-flex items-center">
            <a class="flex items-center text-sm text-gray-500 hover:text-blue-600 focus:outline-none focus:text-blue-600 dark:focus:text-blue-500" href="#">
                Home
            </a>
            <svg class="flex-shrink-0 mx-2 overflow-visible h-4 w-4 text-gray-400 dark:text-neutral-600 dark:text-neutral-600" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m9 18 6-6-6-6" />
            </svg>
        </li>

        <li class="inline-flex items-center">
            <a class="flex items-center text-sm text-gray-500 hover:text-blue-600 focus:outline-none focus:text-blue-600 dark:focus:text-blue-500" href="./index.php">
                Calculate
            </a>
            <svg class="flex-shrink-0 mx-2 overflow-visible h-4 w-4 text-gray-400 dark:text-neutral-600 dark:text-neutral-600" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m9 18 6-6-6-6" />
            </svg>
        </li>

        <li class="inline-flex items-center text-sm font-semibold text-gray-800 truncate dark:text-gray-200" aria-current="page">
            Record List
        </li>

    </ol>

    <hr class="  border-gray-300 my-4">


<a href="./volume.php" class=" mt-4 w-full justify-center py-3 px-4 inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600">
    Calculate Again
  </a>

</div>

<?php include("./template/footer.php"); ?>



<?php
$fileName = "volRecord-list.txt";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Clear all data in the file
    if (isset($_POST['clear_file'])) {
        if (file_exists($fileName)) {
            file_put_contents($fileName, ""); // Clear file content
            echo "<p class='text-green-500'>File content cleared successfully!</p>";
        } else {
            echo "<p class='text-red-500'>File does not exist.</p>";
        }
    }

    // Delete the file
    if (isset($_POST['delete_file'])) {
        if (file_exists($fileName)) {
            unlink($fileName); // Delete the file
            echo "<p class='text-green- 500'>File deleted successfully!</p>";
        } else {
            echo "<p class='text-red-500'>File does not exist.</p>";
        }
    }
}

// Ensure the file exists for reading
if (!file_exists($fileName)) {
    touch($fileName); // Create the file if it doesn't exist
}
// ?>