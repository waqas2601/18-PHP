

<?php
$x = 20;
echo "before condition <br/>";

if($x == 20){
    goto jump;

}
$name = "waqas <br/>";
echo $name;


jump:
echo "statement jumps to line no 16";


for ($i=0; $i<10; $i++){
    echo "$i <br>";

    if($i == 5){
        goto breakLoop;
    }
}

breakLoop:
echo "loop is break"
?>