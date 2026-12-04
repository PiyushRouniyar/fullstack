<?php

function formatPrice($price) {
    return "Rs. " . number_format($price, 2);
}

function getProductsUnderPrice($products, $maxPrice) {

    $filteredProducts = [];

    foreach ($products as $product) {
        if ($product["price"] < $maxPrice) {
            $filteredProducts[] = $product;
        }
    }

    return $filteredProducts;
}

?>
