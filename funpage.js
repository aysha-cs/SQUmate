// This is fun page

// Each object stores a word and hint
var words = [
    { word: "CAMPUS", hint: "The place where university students study and meet." },
    { word: "LIBRARY", hint: "A quiet place to read, study, and borrow books." },
    { word: "STUDENT", hint: "A person who attends classes at university." },
    { word: "EXAM", hint: "A test to check what you have learned." },
    { word: "LECTURE", hint: "A lesson given by a university instructor." },
    { word: "PROJECT", hint: "An assignment that students plan and complete." }
];

// initialize variables
var currentWord = 0;
var score = 0;
var attempts = 3;
var selectedButtons = [];
var finished = false;
var shuffledLetters = [];

//connect html buttons to javascript functions
document.getElementById("checkButton").addEventListener("click", checkAnswer);
document.getElementById("clearButton").addEventListener("click", clearAnswer);
document.getElementById("nextButton").addEventListener("click", nextWord);
document.getElementById("restartButton").addEventListener("click", restartGame);

//change tha letter order randomly
function shuffleLetters(word){
    var letters = word.split("");
    for (var i = letters.length - 1; i >0; i--){
        var j = Math.floor(Math.random() * (i + 1));
        var temp = letters[i];
        letters[i] = letters[j];
        letters[j] = temp;
    }

    //avoid display the correct word before the player start
    if (letters.join("") === word && letters.length > 1){
        var first = letters[0];
        letters[0] = letters[1];
        letters[1] = first;
    }
    return letters;
}

//empty answer boxes, fill each with selected letters
function displayAnswer(){
    var answer = document.getElementById("answer");
    answer.innerHTML = "";
    var count = words[currentWord].word.length;
    for (var i = 0; i < count; i++){
        var box = document.createElement("span");
        box.className = "d-inline-flex justify-content-center align-items-center border border-2 rounded fw-bold fs-5 bg-white text-dark p-2";
        box.style.width = "40px";
        box.style.height = "45px";
        if (i < selectedButtons.length){
            box.textContent = selectedButtons[i].textContent;
            box.className += " bg-secondary-subtle border-dark";
        }
        answer.appendChild(box);
    }
}
//show feedback message
function showMessage(message, type){
    var result = document.getElementById("message");
    result.textContent = message;
    result.className = "text-center fw-bold py-2 mb-2";
    if (type === "success") {
        result.classList.add("text-success");
}
    else if (type === "error") {
        result.classList.add("text-danger");
}
}

//dispaly new word and create button for each letter
function displayWord(){
    attempts = 3;
    finished = false;
    selectedButtons = [];
    shuffledLetters = shuffleLetters(words[currentWord].word);
    document.getElementById("wordNumber").textContent = currentWord + 1;
    document.getElementById("totalWords").textContent = words.length;
    document.getElementById("hint").textContent = words[currentWord].hint;
    document.getElementById("attempts").textContent = "Attempts left: " + attempts;
    document.getElementById("score").textContent = score;
    document.getElementById("progressFill").style.width = (currentWord / words.length * 100) + "%";
    document.getElementById("progressTrack").setAttribute("aria-valuenow", Math.round(currentWord / words.length * 100));
    document.getElementById("checkButton").disabled = false;
    document.getElementById("clearButton").disabled = false;
    document.getElementById("nextButton").hidden = true;
    document.getElementById("restartButton").hidden = true;
    showMessage("", "");
    displayAnswer();

    var lettersContainer = document.getElementById("letters");
    lettersContainer.innerHTML = "";
    for (var i = 0; i < shuffledLetters.length; i++) {
        var button = document.createElement("button");
        button.type = "button";
        button.className = "btn btn-dark fw-bold fs-5 px-3 py-2";
        button.textContent = shuffledLetters[i];
        button.setAttribute("aria-label", "Select letter " + shuffledLetters[i]);
        // A click adds the letter to the answer and disables its button.
        button.addEventListener("click", function() {
            if (finished) return;
            this.disabled = true;
            selectedButtons.push(this);
            displayAnswer();
            showMessage("", "");
        });
        lettersContainer.appendChild(button);
    }
}

//return all chosen letters to buttons
function clearAnswer(){
    if (finished) return;
    for (var i = 0; i < selectedButtons.length; i++){
        selectedButtons[i].disabled = false;
    }

    selectedButtons = [];
    displayAnswer();
    showMessage("", "");
}

//compare player answer with correct answer and update score or attempts
function checkAnswer(){
    if (finished) return;
    var answer = "";
    for (var i =0; i < selectedButtons.length; i++){
        answer += selectedButtons[i].textContent;
    }

    if (answer.length !== words[currentWord].word.length){
        showMessage("Please select all the letters first.", "error");
        return;
    }

    if (answer === words[currentWord].word){
        score += 10;
        document.getElementById("score").textContent = score;
        showMessage("Great job! +10 points 🎉", "success");
        finishRound();
    }

    else{
        attempts--;
        document.getElementById("attempts").textContent = "Attempts left: " + attempts;
        if (attempts === 0){
            showMessage("No attempts left. The word was " + words[currentWord].word + ".", "error");
            finishRound();
        }

        else{
            showMessage("Not quite! Try again.", "error");
            //reset letters
            for (var j = 0; j<selectedButtons.length; j++){
                selectedButtons[j].disabled = false;
                
            }
            selectedButtons = [];
            displayAnswer();
        }
    }
}

//stop the current round and show the correct navigation button
function finishRound(){
    finished = true;
    document.getElementById("checkButton").disabled = true;
    document.getElementById("clearButton").disabled = true;
    if (currentWord === words.length - 1) {
        document.getElementById("progressFill").style.width = "100%";
        document.getElementById("progressTrack").setAttribute("aria-valuenow", "100");
        document.getElementById("restartButton").hidden = false;
        document.getElementById("attempts").textContent = "Final score: " + score + " / " + (words.length * 10);
    } else {
        document.getElementById("nextButton").hidden = false;
    }
}

//move to nect word if current round finished
function nextWord(){
    if (!finished || currentWord >= words.length - 1) return;
    currentWord++;
    displayWord();
}

//reset game
function restartGame(){
    currentWord = 0;
    score = 0;
    displayWord();
}

//start the first round when page load
displayWord();