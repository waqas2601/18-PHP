

<!-- <?php 
setcookie("fruit", "Apple", time()+(8644));
if(isset($_COOKIE['fruit'])){
echo "current cookie is".$_COOKIE['fruit'];
    
}else{
    echo "no cookies found";
}
?> -->


<?php
if (isset($_POST["set"])) {
    setcookie("user", "Waqas", time() + 3600);
}

if (isset($_POST["get"])) {
    if (isset($_COOKIE["user"])) {
        echo $_COOKIE["user"];
    }
}
if (isset($_POST['delete'])){
    setcookie("username", "", time() - 3600);
}
?>

<form method="post">
    <button name="set">Set Cookie</button>
    <button name="get">Get Cookie</button>
    <button name="delete">Delete Cookie</button>
</form>
