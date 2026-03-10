<?php
/**
 * Generate a simple animated video background in GIF format
 * This is a fallback if no video is available
 */

// Create a simple gradient animation using ImageMagick convert command
// Requires ImageMagick to be installed on the server

$output_file = 'login-bg.gif';
$video_dir = __DIR__ . '/../assets/video/';

if (!file_exists($video_dir . $output_file)) {
    // Create a simple animated GIF with gradient
    // This is just a placeholder - in production, use a real video file
    echo "Video file not found. Please add login-bg.mp4 or login-bg.webm to: " . $video_dir;
}
?>