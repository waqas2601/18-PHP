

<?php 
$content = file_get_contents("data.txt");
echo $content;

?>

<?php 
$file = fopen("data.txt", "r");
$content = fread($file, filesize("data.txt"));
fclose($file);

echo $content;
?>