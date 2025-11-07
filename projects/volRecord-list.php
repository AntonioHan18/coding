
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

<?php

$fileName = "volRecord-list.txt";
if (!file_exists($fileName)) {
    touch($fileName);
}
$fileStream = fopen($fileName,"r");

while (!feof($fileStream)) :
    $content = fgets($fileStream);
    if ($content == "\n") continue;

?>

<p class="text-gray-700 bg-white mb-2 font-mono rounded-md">
<?=  $content."sqft3" ?> 
</p>

<?php endwhile; ?>

<a href="./volume.php" class="mb-2 mt-4 w-full justify-center py-3 px-4 inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600">
    Calculate Again
  </a>

   
  <form method="post" action="volDelete.php"  class="inline">
        <button type="submit" name="clear_file" class=" flex-grow justify-center py-3 px-4 inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-red-500 text-red-500 hover:bg-red-500 hover:text-white disabled:opacity-50 disabled:pointer-events-none dark:border-gray-700 dark:text-gray-400 dark:hover:text-white dark:hover:border-red-600 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-red-600">
            Clear All Data
        </button>
    </form>

    <form method="post" action="volDelete.php" class="inline">
    <button type="submit" name="delete_file" class="flex-grow justify-center py-3 px-4 inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-red-500 text-red-500 hover:bg-red-500 hover:text-white disabled:opacity-50 disabled:pointer-events-none dark:border-gray-700 dark:text-gray-400 dark:hover:text-white dark:hover:border-red-600 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-red-600">
        Delete File
    </button>
</form>


</form>

</div>

    

<?php include("./template/footer.php"); ?>


