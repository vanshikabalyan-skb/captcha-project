<?php

session_start();

/*
|--------------------------------------------------------------------------
| Generate Random Binary CAPTCHA
|--------------------------------------------------------------------------
*/

// Generate a random number between 0 and 63
$number = random_int(0, 63);

// Convert decimal number to binary
$captcha = decbin($number);

// Make CAPTCHA exactly 6 characters
$captcha = str_pad($captcha, 6, '0', STR_PAD_LEFT);

// Store CAPTCHA in session
$_SESSION['captcha'] = $captcha;


/*
|--------------------------------------------------------------------------
| Image Settings
|--------------------------------------------------------------------------
*/

$width = 300;
$height = 90;

// Create image
$image = imagecreatetruecolor($width, $height);


/*
|--------------------------------------------------------------------------
| Background
|--------------------------------------------------------------------------
*/

// White background
$background = imagecolorallocate($image, 250, 250, 250);

imagefill(
    $image,
    0,
    0,
    $background
);


/*
|--------------------------------------------------------------------------
| Border
|--------------------------------------------------------------------------
*/

$borderColor = imagecolorallocate(
    $image,
    180,
    180,
    180
);

imagerectangle(
    $image,
    0,
    0,
    $width - 1,
    $height - 1,
    $borderColor
);


/*
|--------------------------------------------------------------------------
| Random Background Lines
|--------------------------------------------------------------------------
*/

for ($i = 0; $i < 12; $i++) {

    $lineColors = [
        imagecolorallocate($image, 255, 80, 80),
        imagecolorallocate($image, 80, 120, 255),
        imagecolorallocate($image, 80, 180, 120),
        imagecolorallocate($image, 180, 80, 200),
        imagecolorallocate($image, 240, 150, 50)
    ];

    $lineColor = $lineColors[
        random_int(0, count($lineColors) - 1)
    ];

    imageline(
        $image,
        random_int(0, $width),
        random_int(0, $height),
        random_int(0, $width),
        random_int(0, $height),
        $lineColor
    );
}


/*
|--------------------------------------------------------------------------
| Random Noise Dots
|--------------------------------------------------------------------------
*/

for ($i = 0; $i < 350; $i++) {

    $dotColors = [
        imagecolorallocate($image, 255, 100, 100),
        imagecolorallocate($image, 100, 120, 255),
        imagecolorallocate($image, 100, 190, 130),
        imagecolorallocate($image, 190, 100, 210),
        imagecolorallocate($image, 230, 160, 70)
    ];

    $dotColor = $dotColors[
        random_int(0, count($dotColors) - 1)
    ];

    imagesetpixel(
        $image,
        random_int(5, $width - 5),
        random_int(5, $height - 5),
        $dotColor
    );
}


/*
|--------------------------------------------------------------------------
| CAPTCHA Text
|--------------------------------------------------------------------------
*/

// Windows Arial Italic font
$font = 'C:/Windows/Fonts/ariali.ttf';

// Check if font exists
$fontAvailable = file_exists($font);


/*
|--------------------------------------------------------------------------
| Character Colors
|--------------------------------------------------------------------------
*/

$textColors = [
    [220, 40, 40],      // Red
    [30, 70, 180],      // Blue
    [20, 140, 70],      // Green
    [150, 40, 170],     // Purple
    [220, 110, 20],     // Orange
    [40, 40, 40]        // Dark
];


/*
|--------------------------------------------------------------------------
| Draw CAPTCHA Characters
|--------------------------------------------------------------------------
*/

$x = 25;

for ($i = 0; $i < strlen($captcha); $i++) {

    $character = $captcha[$i];

    // Random color
    $colorData = $textColors[
        random_int(0, count($textColors) - 1)
    ];

    $textColor = imagecolorallocate(
        $image,
        $colorData[0],
        $colorData[1],
        $colorData[2]
    );


    if ($fontAvailable) {

        // Random font size
        $fontSize = random_int(38, 46);

        // Random rotation
        $angle = random_int(-20, 20);

        // Calculate position
        $y = random_int(55, 70);

        imagettftext(
            $image,
            $fontSize,
            $angle,
            $x,
            $y,
            $textColor,
            $font,
            $character
        );

        // Move next character
        $x += 42;

    } else {

        /*
        |--------------------------------------------------------------------------
        | Fallback if Arial Italic is unavailable
        |--------------------------------------------------------------------------
        */

        imagestring(
            $image,
            5,
            $x,
            30,
            $character,
            $textColor
        );

        $x += 40;
    }
}


/*
|--------------------------------------------------------------------------
| More Distortion Lines
|--------------------------------------------------------------------------
*/

for ($i = 0; $i < 5; $i++) {

    $distortionColors = [
        imagecolorallocate($image, 255, 0, 0),
        imagecolorallocate($image, 0, 80, 255),
        imagecolorallocate($image, 0, 150, 80),
        imagecolorallocate($image, 180, 0, 180)
    ];

    $color = $distortionColors[
        random_int(0, count($distortionColors) - 1)
    ];

    imageline(
        $image,
        0,
        random_int(10, $height - 10),
        $width,
        random_int(10, $height - 10),
        $color
    );
}


/*
|--------------------------------------------------------------------------
| Output PNG
|--------------------------------------------------------------------------
*/

header('Content-Type: image/png');

imagepng($image);

imagedestroy($image);

?>