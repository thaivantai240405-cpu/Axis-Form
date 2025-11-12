<?php
$img = imagecreatetruecolor(400, 400);
$bg = imagecolorallocate($img, 224, 224, 224);
imagefill($img, 0, 0, $bg);
$textColor = imagecolorallocate($img, 102, 102, 102);
imagestring($img, 5, 160, 195, 'No Image', $textColor);
imagepng($img, 'public/img/placeholder.png');
imagedestroy($img);
echo "Created placeholder.png successfully!\n";
