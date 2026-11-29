// Gallery images
var galleryImages = [
    "images/gellary1.jpeg",
    "images/gellary2.jpeg",
    "images/gellary3.jpeg"
];

var currentImage = 0;
var galleryImage = document.getElementById("galleryImage");

// Change image every 3.5 seconds
function changeImage() {
    currentImage = (currentImage + 1) % galleryImages.length;
    galleryImage.src = galleryImages[currentImage];
}

if (galleryImage) {
    setInterval(changeImage, 3500);
}
// Display current date and time
function updateWelcome() {
    var now = new Date();

    document.getElementById("welcomeText").textContent =
        "Welcome to the SQUmate website! Today is " +
        now.toLocaleDateString() +
        ", and the time is " +
        now.toLocaleTimeString();
}

updateWelcome();
setInterval(updateWelcome, 1000);

// Animate the welcome banner
var banner = document.getElementById("welcomeText");

function animateBanner() {
    var parentWidth = banner.parentElement.clientWidth;
    var textWidth = banner.scrollWidth;

    banner.animate(
        [
            { transform: "translateX(" + parentWidth + "px)" },
            { transform: "translateX(-" + textWidth + "px)" }
        ],
        {
            duration: 18000,
            iterations: Infinity,
            easing: "linear"
        }
    );
}

animateBanner();

// Move the welcome banner from right to left
var banner = document.getElementById("welcomeText");

banner.animate(
    [
        { transform: "translateX(100vw)" },
        { transform: "translateX(-100%)" }
    ],
    {
        duration: 18000,
        iterations: Infinity,
        easing: "linear"
    }
);

//_________________________________
const forms = document.querySelectorAll('.needs-validation');

Array.from(forms).forEach(form => {
    form.addEventListener('submit', event => {

        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }

        form.classList.add('was-validated');
    });
});