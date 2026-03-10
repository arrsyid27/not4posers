# Login Page Video Background

## Current Setup
The login page now has a **video background** instead of a static gradient. If no video file is found, it will automatically use an **animated gradient canvas** as a fallback.

## Add Your Own Video

To use a custom video background, follow these steps:

### 1. Prepare Your Video
- Supported formats: **MP4** or **WebM**
- Recommended size: 1920x1080 or larger
- Recommended duration: 10-30 seconds (looping)
- File size: Keep under 10MB for better performance

### 2. Place Video Files
Put your video files in: `c:\xampp\htdocs\n4p-web\assets\video\`

Name them:
- **login-bg.mp4** (MP4 format - primary)
- **login-bg.webm** (WebM format - fallback for better browser compatibility)

### 3. Example
If you have a video file called `my-video.mp4`:
1. Convert or copy it to the video folder as `login-bg.mp4`
2. Refresh the login page
3. Your video should now display as the background!

## How It Works

1. **Browser loads the page** → Video starts playing (if available)
2. **Video not found** → Animated gradient canvas displays automatically
3. **Login button appears** → Click to show/hide login form
4. **Video plays on loop** → Auto-repeats continuously

## Video Overlay
Currently, there's a dark overlay (40% opacity) on top of the video to ensure login form text is readable. You can adjust this in the CSS if needed.

## Audio
The video plays with audio disabled (`muted` attribute). To enable audio, remove the `muted` attribute from the `<video>` tag in `login.php`.

## Free Video Resources

Here are some websites where you can download free videos:

- **Pexels Videos**: https://www.pexels.com/videos/
- **Pixabay Videos**: https://pixabay.com/videos/
- **Unsplash**: https://unsplash.com/videos
- **Coverr**: https://coverr.co/

Search for: "tech", "office", "business", "abstract", "motion" etc.

## Troubleshooting

If the video doesn't display:
1. Check file format (MP4 or WebM)
2. Ensure file is in `assets/video/` folder
3. Check browser console for errors (F12 → Console)
4. Try the canvas animation fallback (working fine!)
