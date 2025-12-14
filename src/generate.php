<?php
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);

$icon = '&#xe800;'; // Default PWA icon
$label = 'PWA каталог:'; // Default label
$message = 'pwastat.ru'; // Default message
$labelColor = '#555555'; // Default label color
$messageColor = '#97CA00'; // Default message color
$colorText = '#ffffff'; // Default text color
$autoFontColor = true; // Automatically change the text color to black or white depending on the background color
// Advanced settings
$imageFormat = 'png'; // Default image format (png, jpg, gif)
$cacheLife = 5; // Default cache life (in seconds)
$scale = 15; // Image scale (Higher = Better quality, but bigger file size.)
$maxScale = 100; // Maximum image scale
$resizeOutput = false; // Downscale the output image to the original size. (!Reduces quality!)
$font = './DejaVuSans.woff'; // Download from https://dejavu-fonts.github.io
$icons = './pwa.woff'; // Download from https://pwastat.ru

$defaultMessageIsSet = true; //Default Message Is set, had to shorten it ;)
/* Defining the colors for the graphs. */
$color_random = '#' . substr(md5(mt_rand()), 0, 6);
$color_brightgreen = '#44cc11';
$color_green = '#97CA00';
$color_yellowgreen = '#a4a61d';
$color_yellow = '#dfb317';
$color_orange = '#fe7d37';
$color_red = '#e05d44';
$color_lightgrey = '#9f9f9f';
$color_cyan = '#00eaff';
$color_blue = '#007ec6';
$color_violet = '#7b16ff';
$color_pink = '#ff69b4';
$color_grey = '#555555';
$color_silver = '#9f9f9f';
$color_black = '#000000';
$color_white = '#ffffff';
$color_success = '#44cc11';
$color_ok = '#97CA00';
$color_important = '#fe7d37';
$color_critical = '#e05d44';
$color_informational = '#007ec6';
$color_inactive = '#9f9f9f';
$color_highlight = '#dbe300';

$connection = 'https'; 

$_GET = array_change_key_case($_GET, CASE_LOWER); // Make all keys lowercase


if (!file_exists($font)) {
    $fontDwnl = file_get_contents($connection . '://pwastat.ru/badgen/DejaVuSans.woff'); // This version of DejaVuSans.woff is modified to work with this script. Official version: https://dejavu-fonts.github.io
    file_put_contents($font, $fontDwnl);
    if (!file_exists($font)) {
        header('Content-Type: image/png');
        readfile($connection . '://i.imgur.com/QfttAR6.png'); 
    }
}
if (!file_exists($icons)) {
    $iconsDwnl = file_get_contents($connection . '://pwastat.ru/badgen/pwa.woff'); 
    file_put_contents($icons, $iconsDwnl);
    if (!file_exists($icons)) {
        header('Content-Type: image/png');
        readfile($connection . '://i.imgur.com/QfttAR6.png'); 
    }
}


if (isset($_GET['label'])) {
    $label = $_GET['label'];
    $label = htmlspecialchars($label);
    $defaultMessageIsSet = false;
}
if (isset($_GET['message'])) {
    $message = $_GET['message'];
    $message = htmlspecialchars($message);
    $defaultMessageIsSet = false;
}


if (isset($_GET['icon'])) {
    // if icon is empty, don't display it
    if (empty($_GET['icon'])) {
        $icon = '';
    } else {
        // All icons are listed here: https://fontawesome.com/v5/cheatsheet/free/brands
//        $icon = htmlspecialchars($_GET['icon']);

        $icon = '&#xe800;';
       
    }
} elseif ($defaultMessageIsSet == true) {
    $icon = '&#xe800;';
}


if (isset($_GET['format'])) {
    $imageFormat = $_GET['format'];
    $imageFormat = htmlspecialchars($imageFormat);
    $imageFormat = strtolower($imageFormat);
    if ($imageFormat != 'png' && $imageFormat != 'jpg' && $imageFormat != 'gif') {
        $imageFormat = 'png';
    }
}
if (isset($_GET['scale'])) {
    $scale = $_GET['scale'];
    if (!is_numeric($scale) || $scale > $maxScale || $scale < 0.1) {
        $scale = 20;
    }
}
if (isset($_GET['resizeoutput'])) {
    if ($_GET['resizeoutput'] == 'true') {
        $resizeOutput = true;
    } else {
        $resizeOutput = false;
    }
}
if (isset($_GET['cache'])) {
    $cacheLife = $_GET['cache'];
    if (!is_numeric($cacheLife)) {
        $cacheLife = 5;
    } elseif ($cacheLife > 31536000) {
        $cacheLife = 31536000;
    } elseif ($cacheLife < 0) {
        $cacheLife = 1;
    }
}



if (isset($_GET['color']) && $_GET['color'] != '') {
    //lowercase color
    $_GET['color'] = strtolower($_GET['color']);
    // check if it is a color code or a color name
    if (preg_match('/^[a-f 0-9]{6}$/i', $_GET['color'])) {
        $messageColor = $_GET['color'];
        $messageColor = '#' . $messageColor;
    } else {
        // check if such color variable exists, if not, set it to red
        if (!isset(${'color_' . $_GET['color']})) {
            $messageColor = '#e05d44';
        } else {
            $messageColor = ${'color_' . $_GET['color']};
        }
    }
}

if (isset($_GET['labelcolor']) && $_GET['labelcolor'] != '') {
    //lowercase color
    $_GET['labelcolor'] = strtolower($_GET['labelcolor']);
    // check if it is a color code or a color name
    if (preg_match('/^[a-f 0-9]{6}$/i', $_GET['labelcolor'])) {
        $labelColor = $_GET['labelcolor'];
        $labelColor = '#' . $labelColor;
    } else {
        // check if such color variable exists, if not, set it to white
        if (!isset(${'color_' . $_GET['labelcolor']})) {
            $labelColor = '#555555';
        } else {
            $labelColor = ${'color_' . $_GET['labelcolor']};
        }
    }
}


if (isset($_GET['fontcolor']) && $_GET['fontcolor'] != '') {
    //lowercase color
    $_GET['fontcolor'] = strtolower($_GET['fontcolor']);
    // check if it is a color code or a color name
    if (preg_match('/^[a-f 0-9]{6}$/i', $_GET['fontcolor'])) {
        $colorText = $_GET['fontcolor'];
        $colorText = '#' . $colorText;
    } else {
        // check if such color variable exists, if not, set it to white
        if (!isset(${'color_' . $_GET['fontcolor']})) {
            $colorText = '#ffffff';
        } else {
            $colorText = ${'color_' . $_GET['fontcolor']};
        }
    }
}


if (isset($_GET['autofontcolor']) && $_GET['autofontcolor'] == 'false') {
    $autoFontColor = false;
} elseif (isset($_GET['autofontcolor']) && $_GET['autofontcolor'] == 'true') {
    $autoFontColor = true;
}


if (isset($icon) && $icon != '') {
    $bbox = imagettfbbox((9 * $scale), 0, $font, $label);
    $labelWidth = $bbox[2] - $bbox[0];
    // There is a bug with the scale and the icon. This is a temporary fix.
    if (isset($_GET['scale'])) {
        $bbox = imagettfbbox(15, 0, $icons, $icon);
    } else {
        $bbox = imagettfbbox((1.06 * $scale), 0, $icons, $icon);
    }
    $iconWidth = $bbox[2] - $bbox[0];
    $labelWidth += ($iconWidth * $scale);

    $bbox = imagettfbbox((9 * $scale), 0, $font, $message);
    $messageWidth = $bbox[2] - $bbox[0];
    $imWidth = $labelWidth + $messageWidth + (15 * $scale);
    $imHeight = (20 * $scale);
} else {
   
    $bbox = imagettfbbox((9 * $scale), 0, $font, $label);
    $labelWidth = $bbox[2] - $bbox[0];
    $labelWidth += (5 * $scale);
    $bbox = imagettfbbox((9 * $scale), 0, $font, $message);
    $messageWidth = $bbox[2] - $bbox[0];
    $imWidth = $labelWidth + $messageWidth + (15 * $scale);
    $imHeight = (20 * $scale);
}



$im = imagecreatetruecolor($imWidth, $imHeight);

$labelColorackground = imagecolorallocate($im, 255, 255, 255);
$colorText = imagecolorallocate($im, hexdec(substr($colorText, 1, 2)), hexdec(substr($colorText, 3, 2)), hexdec(substr($colorText, 5, 2)));
$messageColorHex = $messageColor;
$messageColor = imagecolorallocate($im, hexdec(substr($messageColor, 1, 2)), hexdec(substr($messageColor, 3, 2)), hexdec(substr($messageColor, 5, 2)));
$labelColorHex = $labelColor;
$labelColor = imagecolorallocate($im, hexdec(substr($labelColor, 1, 2)), hexdec(substr($labelColor, 3, 2)), hexdec(substr($labelColor, 5, 2)));
$labelColorText = $colorText;

imagefilledrectangle($im, 0, 0, $imWidth, $imHeight, $messageColor);
imagefilledrectangle($im, 0, 0, $labelWidth + (5 * $scale), $imHeight, $labelColor);


// if (isset($_GET['fontcolor']) && $_GET['fontcolor'] != '') {
if (!isset($_GET['fontcolor']) && $autoFontColor == true) {
    $brightness = (hexdec(substr($labelColorHex, 1, 2)) * 0.299) + (hexdec(substr($labelColorHex, 3, 2)) * 0.587) + (hexdec(substr($labelColorHex, 5, 2)) * 0.114);
    if ($brightness > 165) {
        $labelColorText = imagecolorallocate($im, 0, 0, 0);
    } else {
        $labelColorText = imagecolorallocate($im, 255, 255, 255);
    }
}


if (isset($icon) && $icon != '') {
    $bbox = imagettfbbox((9 * $scale), 0, $icons, $icon);
    $textWidth = $bbox[2] - $bbox[0];
    imagettftext($im, (11 * $scale), 0, (5 * $scale), (15 * $scale), $labelColorText, $icons, $icon);
    // now draw label after icon with offset of 14px (icon width) + 5px (padding)
    $bbox = imagettfbbox((9 * $scale), 0, $font, $label);
    $textWidth = $bbox[2] - $bbox[0];
    // draw label with a bit of padding after the icon ($iconWidth * $scale) + (5 * $scale)
    imagettftext($im, (9 * $scale), 0, ($iconWidth * $scale) + (1 * $scale), (14 * $scale), $labelColorText, $font, $label);
    // imagettftext(image| size,  |angle| x          | y            |    color, |fontfile| text)
} else {
    $bbox = imagettfbbox((9 * $scale), 0, $font, $label);
    $textWidth = $bbox[2] - $bbox[0];
    imagettftext($im, (9 * $scale), 0, (5 * $scale), (14 * $scale), $colorText, $font, $label);
}


// if (isset ($_GET['fontcolor']) && $_GET['fontcolor'] != '' && $autoFontColor == true) {
if (!isset($_GET['fontcolor']) && $autoFontColor == true) {
    $brightness = (hexdec(substr($messageColorHex, 1, 2)) * 0.299) + (hexdec(substr($messageColorHex, 3, 2)) * 0.587) + (hexdec(substr($messageColorHex, 5, 2)) * 0.114);
    if ($brightness > 165) {
        $colorText = imagecolorallocate($im, 0, 0, 0);
    } else {
        $colorText = imagecolorallocate($im, 255, 255, 255);
    }
}


$bbox = imagettfbbox((9 * $scale), 0, $font, $message);
$textWidth = $bbox[2] - $bbox[0];
imagettftext($im, (9 * $scale), 0, $labelWidth + (10 * $scale), (14 * $scale), $colorText, $font, $message);


header('Cache-Control: max-age=' . $cacheLife . ', public');


if ($resizeOutput == true) {
    $resizedImage = imagecreatetruecolor(($imWidth / $scale), ($imHeight / $scale));
    imagecopyresampled($resizedImage, $im, 0, 0, 0, 0, ($imWidth / $scale), ($imHeight / $scale), $imWidth, $imHeight);
    $im = $resizedImage;
}

// Check if image is valid and output header 200 or 400
// get the image size
$imWidth = imagesx($im);
$imHeight = imagesy($im);
if ($imWidth > 1 && $imHeight > 1) {
    header('HTTP/1.1 200 OK');
} else {
    header('HTTP/1.1 400 Bad Request');
    header('Content-Type: image/png');
    readfile('https://i.imgur.com/12cgeqB.png');
    exit;
}


/* Setting the header for the image for better accessibility. */
header('Content-Disposition: inline; filename="' . $label . '-' . $message . '(pwastat.ru).' . $imageFormat . '"; alt="' . $label . ' ' . $message . '"');

/* Setting the content type to image/png and then outputting the image. */
header('Content-Type: image/' . $imageFormat);

// Debug -- Added to see error messages
// header('Content-Type: text/html');
// print_r(base64_encode($im));
// exit;

/* Outputting the image. */
imagepng($im);

/* Destroying the image. (This is not needed, but it is good practice.) */
imagedestroy($im);

exit;
