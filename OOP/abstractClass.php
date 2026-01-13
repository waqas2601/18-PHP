

<?php
abstract class ProductFeatures
{
    abstract function productDetails();
    abstract function productImages();
    abstract function productOwnerDetails();
}

class UploadProduct extends ProductFeatures
{
    function productDetails()
    {
        echo "Product details";
    }
    function productImages()
    {
        echo "Product images";
    }
    function productOwnerDetails()
    {
        echo "Product owner details";
    }
}


$upload = new UploadProduct();
$upload->productDetails();
echo "<br>";
$upload->productImages();
echo "<br>";
$upload->productOwnerDetails();
?>