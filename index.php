<?php 
$name = "Sarthak"; 
$age = 20; 
$image = "house.png"; 
$about_img = "house image"; 

$arr1 = [ 
    "title" => "Training of lecture intent", 
    "image" => "image.png", 
    "caption" => "image of myself" 
]; 

$arr2 = [
    [ 
        "image" => "image/image1.png", 
        "caption" => "picture1", 
        "picture_by" => "Ram" 
    ],
    [ 
        "image" => "image/image2.png", 
        "caption" => "picture2", 
        "picture_by" => "Bipin" 
    ],
    [ 
        "image" => "image/image2.png", 
        "caption" => "picture3", 
        "picture_by" => "Bibek" 
    ]
]; 
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <title>Accessing variable in php</title>
</head>
<body>
    <h1><?= $name ?></h1>
    <h3>My age is <?= $age ?></h3>
    <img src="<?= $image ?>" alt="<?= $about_img ?>" />
    
    <div>Title: <?= $arr1["title"] ?></div>
    <img src="<?= $arr1["image"] ?>" />
    
    <div>
        <?php foreach ($arr2 as $a): ?>
            <figure>
            <img src="<?= $a["image"]?>" alt="<?= $a["caption"] ?>" />
            <h1>Picture by:<?=$a["picture_by"]?></h1>
            <figcaption>
                <?=$a["caption"]?>
            </figcaption>
        </figure>
        <?php endforeach;?>
    </div>
</body>
</html>