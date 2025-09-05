const { word, maxAttempts, currentLevel } = window.GAME_CONFIG;

let attempts = 0;
let ended = false;
let currentCol = 1;

const grid = document.getElementById("grid");
const validateBtn = document.getElementById("validateBtn");

function setActiveRow() {
  document.querySelectorAll(".row").forEach(r => r.classList.remove("row-active"));
  const activeRow = document.querySelector(`.row[data-row='${attempts}']`);
  if (activeRow) activeRow.classList.add("row-active");
}
setActiveRow();

function updateValidateButton() {
  const needed = (attempts === 0 ? word.length - 1 : word.length);
  validateBtn.disabled = currentCol < needed || ended;
}
updateValidateButton();

(function initFirstLetter() {
  const firstCell = grid.querySelector(`.cell[data-row='0'][data-col='0']`);
  if (firstCell) firstCell.textContent = word[0];
})();

document.addEventListener("keydown", (e) => {
  if (ended) return;

  if (e.key === "Enter") {
    if (!validateBtn.disabled) submitGuess();
  } else if (/^[a-zA-Z]$/.test(e.key)) {
    const minCol = (attempts === 0 ? 1 : 0); 
    if (currentCol < word.length) {
      const cell = grid.querySelector(`.cell[data-row='${attempts}'][data-col='${currentCol}']`);
      if (cell) {
        cell.textContent = e.key.toUpperCase();
        currentCol++;
        updateValidateButton();
      }
    }
  } else if (e.key === "Backspace") {
    const minCol = (attempts === 0 ? 1 : 0);
    if (currentCol > minCol) {
      currentCol--;
      const cell = grid.querySelector(`.cell[data-row='${attempts}'][data-col='${currentCol}']`);
      if (cell) cell.textContent = "";
      updateValidateButton();
    }
  }
});

function submitGuess() {
  if (ended) return;

  let guess = "";
  for (let c = 0; c < word.length; c++) {
    const cell = grid.querySelector(`.cell[data-row='${attempts}'][data-col='${c}']`);
    guess += (cell?.textContent || "");
  }

  for (let c = 0; c < word.length; c++) {
    const cell = grid.querySelector(`.cell[data-row='${attempts}'][data-col='${c}']`);
    if (!cell) continue;
    if (guess[c] === word[c]) cell.classList.add("correct");
    else if (word.includes(guess[c])) cell.classList.add("present");
    else cell.classList.add("absent");
  }

  attempts++;
  if (guess === word) {
    ended = true;
    validateBtn.disabled = true;
    const body = new URLSearchParams({ level: String(currentLevel), attempts: String(attempts) });
    fetch('save_score.php', { method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, body })
        .then(r => r.json())
        .then(data => {
        showMessage("Bravo ! Score: " + data.score + (data.unlocked ? " — Nouveau niveau débloqué 🎉" : ""), "success");
        setTimeout(() => { location.href = "home.php"; }, 3000);
        });
    return;
    }
    if (attempts >= maxAttempts) {
    ended = true;
    validateBtn.disabled = true;
    showMessage("Perdu ❌ Le mot était : " + word, "error");
    return;
    }


  setActiveRow();
  currentCol = 0; 
  updateValidateButton();
}
function showMessage(text, type = "success") {
  const msgBox = document.getElementById("gameMessage");
  msgBox.textContent = text;
  msgBox.className = "game-message " + type;
  msgBox.style.display = "block";

  if (type === "success" || type === "error") {
    setTimeout(() => {
      msgBox.style.display = "none";
    }, 4000);
  }
}

