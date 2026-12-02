<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>
    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>
    <?php
        include 'functions.php';
        $categories = ["Laptops", "Phones", "Accessories", "Audio"];

        echo "<ul>";

        foreach($categories as $category){

            echo "<li>$category</li>";
        }

        echo "</ul>";

        $product = [
            "name" => "Wireless Mouse",
            "price" => 850,
            "stock" => 12
        ];

        echo "<h1 style='color:red'>Sample Product</h1>";

        echo "<h2>".$product["name"]."</h2>";
        echo "<h2>".$product["price"]."</h2>";
        echo "<h2>".$product["stock"]."</h2>";

    ?>
<?php  $product = [
            "name" => "Wireless Mouse",
            "price" => 850,
            "stock" => 12
        ]; ?>

    <h1 style="color:blue">Sample Product</h1>
    <h2><?=$product["name"]?></h2>
    <h2><?=$product["price"]?></h2>
    <h2><?=$product["stock"]?></h2>

<?php
        $products = [
            ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
            ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
            ["id"=>103, "name"=>"Lenovo Yoga", "category"=>"Laptop", "price"=>150000, "stock"=>10],
            ["id"=>104, "name"=>"Iphone Charger", "category"=>"Charging Equipment", "price"=>1500, "stock"=>5],
        ];

        $expensiveProducts = array_filter(
            $products,
            fn($product)=>$product["price"]>500
        );

?>

<h1 style="color:green">All Products</h1>

<?php      foreach($products as $product):

        foreach($product as $key=>$value):

?>
            <h2><?=$key?> : <?=$value?></h2>

<?php      endforeach;?>
<br>
<?php      endforeach;?>

<h2>Expensive Products:</h2>

    <?php foreach($expensiveProducts as $expensiveProduct): ?>

        <p><?=$expensiveProduct["name"]?></p>
        <p><?=formatPrice($expensiveProduct["price"])?></p>

    <?php endforeach; ?>

</body>
</html>