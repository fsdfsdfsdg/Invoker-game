// Invoker Speed Game

const SKILLS = [
    { name: 'Cold Snap',       combo: 'QQQ' },
    { name: 'Ghost Walk',      combo: 'QQW' },
    { name: 'Ice Wall',        combo: 'QQE' },
    { name: 'EMP',             combo: 'WWW' },
    { name: 'Tornado',         combo: 'WWQ' },
    { name: 'Alacrity',        combo: 'WWE' },
    { name: 'Sun Strike',      combo: 'EEE' },
    { name: 'Forge Spirit',    combo: 'EEW' },
    { name: 'Chaos Meteor',    combo: 'EEQ' },
    { name: 'Deafening Blast', combo: 'QWE' }
];

let timer = 60;
let score = 0;
let correct = 0;
let currentSkill = null;
let gameActive = false;
let timerInterval = null;

const timerEl = document.getElementById('timer');
const scoreEl = document.getElementById('score');
const correctEl = document.getElementById('correct');
const skillNameEl = document.getElementById('skill-name');
const skillComboEl = document.getElementById('skill-combo');
const inputEl = document.getElementById('skill-input');
const startBtn = document.getElementById('start-btn');
const restartBtn = document.getElementById('restart-btn');
const resultPanel = document.getElementById('result-panel');
const finalScoreEl = document.getElementById('final-score');
const finalCorrectEl = document.getElementById('final-correct');
const saveStatusEl = document.getElementById('save-status');
const skillsGrid = document.getElementById('skills-grid');

// Отобразить список скиллов
SKILLS.forEach(s => {
    const div = document.createElement('div');
    div.className = 'skill-card';
    div.innerHTML = `<span class="combo">${s.combo}</span><span class="name">${s.name}</span>`;
    skillsGrid.appendChild(div);
});

function randomSkill() {
    return SKILLS[Math.floor(Math.random() * SKILLS.length)];
}

function showNextSkill() {
    currentSkill = randomSkill();
    skillNameEl.textContent = currentSkill.name;
    skillComboEl.textContent = currentSkill.combo;
    inputEl.value = '';
    inputEl.focus();
}

function startGame() {
    timer = 60;
    score = 0;
    correct = 0;
    gameActive = true;

    timerEl.textContent = timer;
    scoreEl.textContent = score;
    correctEl.textContent = correct;

    startBtn.style.display = 'none';
    restartBtn.style.display = 'none';
    resultPanel.style.display = 'none';
    inputEl.disabled = false;

    showNextSkill();

    timerInterval = setInterval(() => {
        timer--;
        timerEl.textContent = timer;
        if (timer <= 0) {
            endGame();
        }
    }, 1000);
}

function endGame() {
    gameActive = false;
    clearInterval(timerInterval);
    inputEl.disabled = true;
    skillNameEl.textContent = 'Время вышло!';
    skillComboEl.textContent = '—';

    finalScoreEl.textContent = score;
    finalCorrectEl.textContent = correct;
    resultPanel.style.display = 'block';
    restartBtn.style.display = 'inline-block';

    // Сохранить результат
    saveStatusEl.textContent = 'Сохранение...';
    fetch('save_score.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ score: score, correct: correct })
    })
    .then(r => r.json())
    .then(data => {
        if (data.ok) {
            saveStatusEl.textContent = 'Результат сохранён!';
            saveStatusEl.style.color = '#22c55e';
        } else {
            saveStatusEl.textContent = 'Ошибка сохранения: ' + (data.error || '');
            saveStatusEl.style.color = '#ef4444';
        }
    })
    .catch(() => {
        saveStatusEl.textContent = 'Не удалось сохранить результат';
        saveStatusEl.style.color = '#ef4444';
    });
}

function checkInput() {
    if (!gameActive || !currentSkill) return;

    const val = inputEl.value.toUpperCase().replace(/[^QWE]/g, '');
    inputEl.value = val;

    if (val.length === 3) {
        if (val === currentSkill.combo) {
            // Правильно
            score += 10;
            correct++;
            scoreEl.textContent = score;
            correctEl.textContent = correct;
            inputEl.classList.add('correct-flash');
            setTimeout(() => inputEl.classList.remove('correct-flash'), 300);
            showNextSkill();
        } else {
            // Неправильно — штраф 2 очка (не ниже 0)
            score = Math.max(0, score - 2);
            scoreEl.textContent = score;
            inputEl.classList.add('wrong-flash');
            setTimeout(() => inputEl.classList.remove('wrong-flash'), 300);
            inputEl.value = '';
        }
    }
}

// События
startBtn.addEventListener('click', startGame);
restartBtn.addEventListener('click', startGame);

inputEl.addEventListener('input', checkInput);

inputEl.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        // Если меньше 3 символов — ничего, иначе checkInput уже сработает
        if (inputEl.value.length === 3) {
            checkInput();
        }
    }
});

// Фокус на поле при клике по зоне
document.querySelector('.input-area').addEventListener('click', () => {
    if (gameActive) inputEl.focus();
});
