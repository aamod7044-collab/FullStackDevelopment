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

    <h2>Exercise 1: Categories</h2>
    <?php

require_once "functions.php";

// Exercise 1
echo "<h3>Exercise 1</h3>";

$categories = ["Laptops", "Phones", "Accessories", "Audio"];

foreach ($categories as $category) {
    echo $category . "<br>";
}


// Exercise 2
echo "<h3>Exercise 2</h3>";

$product = [
    "name" => "Wireless Mouse",
    "price" => 850,
    "stock" => 12
];

echo "Name: " . $product["name"] . "<br>";
echo "Price: Rs. " . $product["price"] . "<br>";
echo "Stock: " . $product["stock"] . "<br>";


// Exercise 3
echo "<h3>Exercise 3</h3>";

$products = [
    ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
    ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
    ["id"=>103, "name"=>"Laptop", "category"=>"Laptops", "price"=>55000, "stock"=>5],
    ["id"=>104, "name"=>"Headphones", "category"=>"Audio", "price"=>1500, "stock"=>8],
    ["id"=>105, "name"=>"Mobile Phone", "category"=>"Phones", "price"=>25000, "stock"=>0]
];

echo "Product catalogue created.<br>";


// Exercise 4
echo "<h3>Exercise 4</h3>";

foreach ($products as $product) {
    echo "Name: " . $product["name"] . "<br>";
    echo "Category: " . $product["category"] . "<br>";
    echo "Price: Rs. " . $product["price"] . "<br>";
    echo "Stock: " . $product["stock"] . "<br><br>";
}


// Exercise 5
echo "<h3>Exercise 5</h3>";
echo "Products above Rs. 500:<br><br>";

$filteredProducts = array_filter($products, function ($product) {
    return $product["price"] > 500;
});

foreach ($filteredProducts as $product) {
    echo $product["name"] . " - Rs. " . $product["price"] . "<br>";
}


// Exercise 6
echo "<h3>Exercise 6</h3>";
echo "Products with stock below 10:<br><br>";

$lowStock = array_filter($products, function ($product) {
    return $product["stock"] < 10;
});

foreach ($lowStock as $product) {
    echo $product["name"] . " - Stock: " . $product["stock"] . "<br>";
}


// Exercise 7
echo "<h3>Exercise 7</h3>";

$names = array_map(function ($product) {
    return $product["name"];
}, $products);

foreach ($names as $name) {
    echo $name . "<br>";
}


// Exercise 8
echo "<h3>Exercise 8</h3>";

$productList = array_map(function ($product) {
    return $product["name"] . " - Rs. " . $product["price"];
}, $products);

foreach ($productList as $item) {
    echo $item . "<br>";
}


// Exercise 9
echo "<h3>Exercise 9</h3>";

$total = array_reduce($products, function ($sum, $product) {
    return $sum + ($product["price"] * $product["stock"]);
}, 0);

echo "Total stock value: Rs. " . $total . "<br>";


// Exercise 10
echo "<h3>Exercise 10</h3>";

$count = array_reduce($products, function ($count, $product) {
    if ($product["stock"] > 0) {
        $count++;
    }

    return $count;
}, 0);

echo "Number of products in stock: " . $count . "<br>";


// Exercise 11
echo "<h3>Exercise 11</h3>";

$reversedProducts = array_reverse($products);

echo "Original order:<br>";

foreach ($products as $product) {
    echo $product["name"] . "<br>";
}

echo "<br>Reversed order:<br>";

foreach ($reversedProducts as $product) {
    echo $product["name"] . "<br>";
}


// Exercise 12
echo "<h3>Exercise 12</h3>";

foreach ($products as $product) {
    echo $product["name"] . " - " . formatPrice($product["price"]) . "<br>";
}


// Exercise 13
echo "<h3>Exercise 13</h3>";
echo "Products at or below Rs. 1000:<br><br>";

$cheapProducts = getProductsUnderPrice($products, 1000);

foreach ($cheapProducts as $product) {
    echo $product["name"] . " - " . formatPrice($product["price"]) . "<br>";
}


// Exercise 14
echo "<h3>Exercise 14</h3>";

echo "Functions loaded from functions.php.<br>";
echo formatPrice(850);

?>
</body>
</html>