function openModal(videoUrl) {
    const modal = document.getElementById('videoModal');
    const videoPlayer = document.getElementById('videoPlayer');

    videoPlayer.src = videoUrl;
    modal.style.display = 'block';
}

function closeModal() {
    const modal = document.getElementById('videoModal');
    const videoPlayer = document.getElementById('videoPlayer');

    videoPlayer.pause();
    videoPlayer.currentTime = 0;
    modal.style.display = 'none';
}
