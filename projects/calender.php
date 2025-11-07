<?php require("./template/header.php"); ?>
<?php include("./template/sidebar.php"); ?>

<section class="bg-gray-100 p-10 rounded-lg">
    <hr class="border-gray-100 my-4">
    <p class="text-5xl text-center my-5">
        <?php date_default_timezone_set("Asia/Yangon") ?>
        <?= date("d / D / M / Y | h:i:s A") ?>
    </p>

</section>

<?php include("./template/footer.php"); ?>
