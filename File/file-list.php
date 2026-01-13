

<?php 
$files = scandir("File");

if ($files !== false) {
    foreach ($files as $file) {
        echo $file . "<br>";
    }
} else {
    echo "Folder not found!";
}

?>