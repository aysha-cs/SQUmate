// Display the current date and time in the welcome banner
function updateWelcome() {
    var now = new Date();

    var date = now.toLocaleDateString();
    var time = now.toLocaleTimeString();

    document.getElementById("welcomeText").textContent =
        "Welcome to the SQUmate website! Today is " +
        date + ", and the time is " + time;
}

// Update the time every second
updateWelcome();
setInterval(updateWelcome, 1000);


// Store the gallery images in an array
var galleryImages = [
    "images/gellary1.jpeg",
    "images/gellary2.jpeg",
    "images/gellary3.jpeg"
];

// Start with the first image
var currentImage = 0;

// Change the gallery image automatically
function changeImage() {
    currentImage++;

    if (currentImage >= galleryImages.length) {
        currentImage = 0;
    }

    document.getElementById("galleryImage").src =
        galleryImages[currentImage];
}

// Change image every 3.5 seconds
setInterval(changeImage, 3500);