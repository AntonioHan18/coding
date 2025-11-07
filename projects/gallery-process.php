<pre
<?php

$saveFolder = "photos";

if(!is_dir($saveFolder)){
    mkdir($saveFolder);
}


// print_r($_FILES);

// print_r(pathinfo($_FILES["upload"]["name"])["extension"]);
// print_r($_FILES["upload"]["tmp_name"])[$key];

// $arr = explode(".",$_FILES["upload"]["name"]);
// echo end($arr);

foreach ($_FILES["upload"]["name"] as $key => $name) {  
    $ext = pathinfo($name)["extension"];
    $fileName = $saveFolder . "/".uniqid().'.'.$ext;

    if(move_uploaded_file($_FILES["upload"]["tmp_name"][$key],$fileName)){
        header("Location:gallery.php");
}else{
    echo "file upload failed";      
    }
}


?>

