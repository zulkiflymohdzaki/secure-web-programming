const seats = document.querySelector('#seats');
const rooms = [...document.querySelectorAll('#rooms li')];
const result = document.querySelector('#result');

function showMatches() {
  const needed = seats.valueAsNumber || 1;        // an empty field counts as 1
  for (const room of rooms) {
    room.hidden = Number(room.dataset.seats) < needed;
  }
  const count = rooms.filter((room) => !room.hidden).length;
  result.textContent = `${count} of ${rooms.length} rooms are large enough`;
}

seats.addEventListener('input', showMatches);
showMatches();
