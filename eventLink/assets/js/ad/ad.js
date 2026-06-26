const popup = document.getElementById("videoPopup");
const closeBtn = document.getElementById("closeBtn");


function showPopup() {
popup.style.bottom = "20px"; // Slide up animation
}


function hidePopup() {
popup.style.bottom = "-600px"; // Slide down
}


// Show popup every 3 minutes
setInterval(showPopup, 180000); // 180000ms = 3 minutes


// Close button
closeBtn.addEventListener("click", hidePopup);


// Show popup first time after 5 seconds
setTimeout(showPopup, 5000);


const video = document.getElementById("adVideo");
const muteBtn = document.getElementById("muteBtn");

muteBtn.onclick = function () {
    video.muted = !video.muted;
    muteBtn.textContent = video.muted ? "ðŸ”‡" : "ðŸ”Š";
};