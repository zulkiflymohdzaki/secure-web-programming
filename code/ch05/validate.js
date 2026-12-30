const form = document.querySelector('#booking');
const message = document.querySelector('#message');

form.addEventListener('submit', (event) => {
  const date = form.elements.date.value;      // 'YYYY-MM-DD'
  const now = new Date();
  const today = [
    now.getFullYear(),
    String(now.getMonth() + 1).padStart(2, '0'),
    String(now.getDate()).padStart(2, '0'),
  ].join('-');

  if (date < today) {
    event.preventDefault();                   // stop the submission
    message.textContent = 'The date cannot be in the past.';
  }
});
