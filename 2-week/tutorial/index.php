<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
	<?php
$categories=["Laptops","Phones","Accessories","Audio"];
foreach ($categories as $c) {
echo(" ".$c."<br>");
}
$product = [
    "name" => "Wireless Mouse",
    "price" => 850,
    "stock" => 12
];

echo "Name:".$product["name"]."<br>";
echo"Price:".$product["price"]."<br>";
echo"Stock:".$product["stock"]."<br>";

$products = [
    ["id" => 101, "name" => "Wireless Mouse", "category" => "Accessories", "price" => 850, "stock" => 12],
    ["id" => 102, "name" => "USB-C Cable", "category" => "Accessories", "price" => 350, "stock" => 25],
    ["id" => 103, "name" => "Keyboard", "category" => "Accessories", "price" => 850, "stock" => 30],
    ["id" => 104, "name" => "Speaker", "category" => "Accessories", "price" => 650, "stock" => 50]
];

foreach ($products as $p) {
    echo "Product Id: {$p['id']}, Name: {$p['name']}, Category: {$p['category']}, Price: {$p['price']}, Stock: {$p['stock']}.<br>";
};
$categoriezed_product=array_filter($products,fn($p)=>
$p['price']>=500
);
echo "Product price above 500<br>";
foreach($categoriezed_product as $cp){
echo "Product Id: {$cp['id']}, Name: {$cp['name']}, Category: {$cp['category']}, Price: {$cp['price']}, Stock: {$cp['stock']}.<br>";
}
echo "Product stock below 15<br>";
$categoriezed_stock=array_filter($products,fn($p)=>$p['stock']<15);
foreach($categoriezed_stock as $cs){
echo "Product Id: {$cs['id']}, Name: {$cs['name']}, Category: {$cs['category']}, Price: {$cs['price']}, Stock: {$cs['stock']}.<br>";
}
$catogorized_name=array_map(fn($p)=>$p['name'],$products);
echo "The products name only";
foreach ($catogorized_name as $cn){
	echo $cn."<br>";
}
$categorize_product_price=array_map(fn($p)=>["name"=>$p['name'],"price"=>$p['price']], $products);
foreach($categorize_product_price as $cpp){
echo "Name: ".$cpp['name'] ." "."Price: ".$cpp['price']."<br>";
}
$total_price=array_reduce($products, fn($acc,$cur)=>$acc+($cur['stock']*$cur['price']),0);
echo "Total Price ".$total_price;
$reveresed_ordered=array_reverse($products);
echo "<br>Reversed ordered array<br>";
foreach($reveresed_ordered as $ro){
 echo "Product Id: {$ro['id']}, Name: {$ro['name']}, Category: {$ro['category']}, Price: {$ro['price']}, Stock: {$ro['stock']}.<br>";

}

function formatPrice($price){
echo "Rs:".$price;
}
foreach($products as $p){
	echo formatPrice($p['price']."<br>");

}

function getProductsUnderPrice($arr1,$max_price){
	$products_max_price=[];
	foreach($arr1 as $p){
		if ($p['price']<=$max_price){
			$products_max_price[]=$p;
		}
	}
	return $products_max_price;
}
$filteredProduct=getProductsUnderPrice($products,1000);
foreach($filteredProduct as $pmp){
	echo "<br>".$pmp['name']."-".$pmp['price'];
}
	?>
</body>
</html>