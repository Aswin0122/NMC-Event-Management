<?php
// Generate Sample Event Images
// Run this script once to create sample images

$upload_dir = 'uploads/events/';

if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// Sample event images data
$events = [
    [
        'name' => 'tech-fest.jpg',
        'text' => 'Tech Fest 2026',
        'color' => [52, 152, 219] // Blue
    ],
    [
        'name' => 'cultural-night.jpg',
        'text' => 'Cultural Night',
        'color' => [155, 89, 182] // Purple
    ],
    [
        'name' => 'sports-day.jpg',
        'text' => 'Sports Day',
        'color' => [46, 204, 113] // Green
    ],
    [
        'name' => 'ai-workshop.jpg',
        'text' => 'AI & ML Workshop',
        'color' => [230, 126, 34] // Orange
    ],
    [
        'name' => 'guest-lecture.jpg',
        'text' => 'Guest Lecture',
        'color' => [231, 76, 60] // Red
    ],
    [
        'name' => 'hackathon.jpg',
        'text' => 'Hackathon 2026',
        'color' => [26, 188, 156] // Teal
    ]
];

foreach ($events as $event) {
    $width = 400;
    $height = 300;
    
    // Create image
    $image = imagecreatetruecolor($width, $height);
    
    // Fill background
    $bg_color = imagecolorallocate($image, $event['color'][0], $event['color'][1], $event['color'][2]);
    imagefill($image, 0, 0, $bg_color);
    
    // Add text
    $text_color = imagecolorallocate($image, 255, 255, 255);
    $text = $event['text'];
    
    // Calculate text position (center)
    $font_size = 4; // Built-in font size (1-5)
    $text_width = imagefontwidth($font_size) * strlen($text);
    $text_height = imagefontheight($font_size);
    $x = ($width - $text_width) / 2;
    $y = ($height - $text_height) / 2;
    
    imagestring($image, $font_size, $x, $y, $text, $text_color);
    
    // Add "NMC Events" watermark
    $watermark = "NMC Events";
    $wm_width = imagefontwidth(3) * strlen($watermark);
    $wm_x = ($width - $wm_width) - 10;
    $wm_y = $height - 25;
    imagestring($image, 3, $wm_x, $wm_y, $watermark, $text_color);
    
    // Save as JPEG
    $file_path = $upload_dir . $event['name'];
    imagejpeg($image, $file_path, 90);
    imagedestroy($image);
    
    echo "Created: " . $event['name'] . "<br>";
}

echo "<h3>All sample images created successfully!</h3>";
echo "<p>Now you can use the admin panel to upload events with these images.</p>";
echo "<a href='index.php'>Go to Home Page</a>";
?>
