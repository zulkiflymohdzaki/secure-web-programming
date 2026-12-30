async function loadRooms() {
  const list = document.querySelector('#rooms');

  try {
    const response = await fetch('/api/rooms.php', {
      headers: { Accept: 'application/json' },
    });
    if (!response.ok) {
      throw new Error(`HTTP ${response.status}`);
    }

    const rooms = await response.json();
    for (const room of rooms) {
      const item = document.createElement('li');
      item.textContent = `${room.name} (${room.capacity} seats)`;
      list.append(item);
    }
  } catch (error) {
    console.error(error);
    list.textContent = 'The room list could not be loaded.';
  }
}

loadRooms();
