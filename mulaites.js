const plates = [
 { src: 'ishihara2.jpeg', answer: '2' },
 { src: 'ishihara3.jpg', answer: '3' },
 { src: 'ishihara7.jpeg', answer: '7' }
];
let currentIndex = 0;
let score = 0;
const plateImg = document.getElementById('plate');
const buttonsDiv = document.getElementById('buttons');
const resultDiv = document.getElementById('result');
const scoreP = document.getElementById('score');
const restartBtn = document.getElementById('restartBtn');
for (let i = 0; i <= 9; i++) {
 const btn = document.createElement('button');
 btn.textContent = i;
 btn.addEventListener('click', () => handleAnswer(i));
 buttonsDiv.appendChild(btn);
}
function handleAnswer(selectedAnswer) {
 if (selectedAnswer.toString() === plates[currentIndex].answer) {
 score++;
 }
 currentIndex++;
 if (currentIndex < plates.length) {
 plateImg.src = plates[currentIndex].src;
 } else {
 showResult();
 }
}
function showResult() {
 document.getElementById('test-area').classList.add('hidden');
 resultDiv.classList.remove('hidden');
 scoreP.textContent = `Jawaban benar: ${score} dari ${plates.length}`;
}
restartBtn.addEventListener('click', () => {
 currentIndex = 0;
 score = 0;
 plateImg.src = plates[currentIndex].src;
 document.getElementById('test-area').classList.remove('hidden');
 resultDiv.classList.add('hidden');
});