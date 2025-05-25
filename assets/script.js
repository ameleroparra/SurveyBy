let questionIndex = 1;  //how many questions created, starts at 1 to no overlap index 0 question


document.getElementById("newQuestion").addEventListener("click", function () {

    const group = document.getElementById("questionsGroup");
    const newDiv = document.createElement("div");


    newDiv.className = "questionBlock";
    // content of the questionBlock
    newDiv.innerHTML = `
        <label>Question ${questionIndex + 1}</label><br>
        <input type="text" name="questions[${questionIndex}][text]" placeholder="Enter your question" required><br>
        <input type="radio" name="questions[${questionIndex}][answer]" value="yes" required>yes
        <input type="radio" name="questions[${questionIndex}][answer]" value="no" required>no<br><br>
    `;

    group.appendChild(newDiv); // new child at the botton of the group
    questionIndex++;
});

// show survey and hide button
document.getElementById("showFormbtn").addEventListener("click", function () {
    document.getElementById("survey").classList.remove("hidden");
    document.getElementById("showFormbtn").classList.add("hidden");
});
