const cells = document.querySelectorAll(".cell");
const resetBtn = document.querySelector("#reset");
const msgContainer = document.querySelector(".msg-container");
const msg = document.querySelector("#msg");
const newBtn = document.querySelector("#new-btn");

const winConditions = [
    [0, 1, 2],
    [3, 4, 5],
    [6, 7, 8],
    [0, 3, 6],
    [1, 4, 7],
    [2, 5, 8],
    [0, 4, 8],
    [2, 4, 6],
    [1, 6, 9],
];

let options = ["", "", "", "", "", "", "", "", ""];
let currentPlayer = "X";
let running = false;

startGame();

function startGame() {
    cells.forEach(cell => cell.addEventListener("click", cellClicked));
    resetBtn.addEventListener("click", resetGame);
    newBtn.addEventListener("click", newGame);
    running = true;
}

// Saat cell diklik
function cellClicked() {
    const index = this.getAttribute("cellIndex");

    if (options[index] !== "" || !running) return;

    updateCell(this, index);
    checkWinner();
}

function updateCell(cell, index) {
    options[index] = currentPlayer;
    cell.textContent = currentPlayer;
}

function changePlayer() {
    currentPlayer = currentPlayer === "X" ? "O" : "X";
}

// Mengecek pemenang
function checkWinner() {
    let roundWon = false;

    for (let i = 0; i < winConditions.length; i++) {
        const [a, b, c] = winConditions[i];
        if (options[a] === "" || options[b] === "" || options[c] === "") continue;
        if (options[a] === options[b] && options[b] === options[c]) {
            roundWon = true;
            break;
        }
    }

    if (roundWon) {
        showWinner(`${currentPlayer} Wins!`);
        running = false;
    } else if (!options.includes("")) {
        showWinner("Draw!");
        running = false;
    } else {
        changePlayer();
    }
}

function showWinner(result) {
    msg.textContent = result;
    msgContainer.classList.remove("hide");
}

function resetGame() {
    options = ["", "", "", "", "", "", "", "", ""];
    cells.forEach(cell => cell.textContent = "");
    currentPlayer = "X";
    running = true;
    msgContainer.classList.add("hide");
}

function newGame() {
    resetGame();
}
        