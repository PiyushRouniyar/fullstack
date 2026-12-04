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
       $categories = ["Laptops", "Phones", "Accessories", "Audio"];
       foreach ($categories as $category) {
    echo $category . "<br>";
}
echo "<hr>";

echo "<h2>Products Name</h2>";

$product = [
    "name" => "Wireless Mouse",
    "price" => 850,
    "stock" => 12
];
echo "Product Name: " . $product["name"] . "<br>";
echo "Price: Rs. " . $product["price"] . "<br>";
echo "Stock: " . $product["stock"];
echo "<hr>";

echo "<h2>Product details </h2>";

$products = [
    ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],

    ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],

    ["id"=>103, "name"=>"Laptop", "category"=>"Laptops", "price"=>75000, "stock"=>8],

    ["id"=>104, "name"=>"Smartphone", "category"=>"Phones", "price"=>45000, "stock"=>10],

    ["id"=>105, "name"=>"Headphones", "category"=>"Audio", "price"=>2500, "stock"=>15]

];

foreach ($products as $product) {
    echo "ID: " . $product["id"] . "<br>";
    echo "Name: " . $product["name"] . "<br>";
    echo "Category: " . $product["category"] . "<br>";
    echo "Price: Rs. " . $product["price"] . "<br>";
    echo "Stock: " . $product["stock"] . "<br>";
    echo "<hr>";
}

$filteredProducts = array_filter($products, function($product) {
    return $product["price"] > 500;
});
echo "<h4>Price above Rs500 products</h4>";
foreach ($filteredProducts as $product) {
    echo "Name: " . $product["name"] . "<br>";
    echo "Price: Rs. " . $product["price"] . "<br>";
}

echo"<hr>";

echo "<h4>Product below stock 10 </h4>";

$lowStockProducts = array_filter($products, function($product) {
    return $product["stock"] < 10;
});

foreach ($lowStockProducts as $product) {
    echo "Product: " . $product["name"] . "<br>";
    echo "Stock: " . $product["stock"] . "<br>";
}
echo "<hr>";
echo "<h4>Total Stock Prices</h4>";

$totalValue = array_reduce($products, function($accumulator, $product) {
    return $accumulator + ($product["price"] * $product["stock"]);
}, 0);

echo "Total Stock Value: Rs. " . $totalValue;


echo "<hr>";
echo "<h4>Total Stock Items</h4>";

$totalProducts = array_reduce($products, function($count, $product) {
    return $count + ($product["stock"] > 0 ? 1 : 0);
}, 0);

echo "Total products in stock: " . $totalProducts;

echo "<hr>";
?>
<?php

$reversedProducts = array_reverse($products);

echo "<h3>Reversed Product Catalogue</h3>";

foreach ($reversedProducts as $product) {
    echo "ID: " . $product["id"] . "<br>";
    echo "Name: " . $product["name"] . "<br>";
    echo "Price: Rs. " . $product["price"] . "<br>";
    echo "Stock: " . $product["stock"] . "<br><hr>";
}

echo "<h3>Original Product Catalogue</h3>";

foreach ($products as $product) {
    echo $product["name"] . "<br>";
}
echo "<hr>";

function formatPrice($price) {
    return "Rs. " . $price;
}

$products = [
    ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
    ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
    ["id"=>103, "name"=>"Laptop", "category"=>"Laptops", "price"=>75000, "stock"=>8],
    ["id"=>104, "name"=>"Smartphone", "category"=>"Phones", "price"=>45000, "stock"=>10],
    ["id"=>105, "name"=>"Headphones", "category"=>"Audio", "price"=>2500, "stock"=>5]
];


echo "<h3>Product Catalogue</h3>";

foreach ($products as $product) {
    echo "Product: " . $product["name"] . "<br>";
    echo "Price: " . formatPrice($product["price"]) . "<br>";
    echo "Stock: " . $product["stock"] . "<br><hr>";
}


// Function to filter products by maximum price
function getProductsUnderPrice($products, $maxPrice) {

    return array_filter($products, function($product) use ($maxPrice) {
        return $product["price"] <= $maxPrice;
    });

}

$filteredProducts = getProductsUnderPrice($products, 1000);

echo "<h3>Products Under Rs. 1000</h3>";

foreach ($filteredProducts as $product) {
    echo "Product: " . $product["name"] . "<br>";
    echo "Price: Rs. " . $product["price"] . "<br>";
    echo "Stock: " . $product["stock"] . "<br><hr>";
}
   // Exercise 13: Use getProductsUnderPrice() from functions.php
    echo "<hr>";
    echo "<h4>Exercise 13: Products Under Rs. 1000</h4>";

    $cheapProducts = getProductsUnderPrice($products, 1000);

    foreach ($cheapProducts as $product) {
        echo "Product Name: " . $product["name"] . "<br>";
        echo "Price: " . formatPrice($product["price"]) . "<br>";
        echo "Category: " . $product["category"] . "<br>";
        echo "<br>";
    }

?>
</body>
</html>
