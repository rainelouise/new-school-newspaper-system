<?php
$uploadDir = 'uploads/images/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$defaultImagePath = 'assets/images/default-article.jpg';
$assetsDir = 'assets/images/';

if (!file_exists($assetsDir)) {
    mkdir($assetsDir, 0755, true);
}

if (!file_exists($defaultImagePath)) {
    $width = 400;
    $height = 300;

    $image = imagecreate($width, $height);

    $bgColor = imagecolorallocate($image, 59, 130, 246); 
    $textColor = imagecolorallocate($image, 255, 255, 255); 

    imagefill($image, 0, 0, $bgColor);

    $text = "School Times";
    $fontSize = 5;
    $textWidth = imagefontwidth($fontSize) * strlen($text);
    $textHeight = imagefontheight($fontSize);
    $x = ($width - $textWidth) / 2;
    $y = ($height - $textHeight) / 2;

    imagestring($image, $fontSize, $x, $y, $text, $textColor);

    imagejpeg($image, $defaultImagePath, 90);
    imagedestroy($image);
}

echo "Setup completed successfully!";
?>