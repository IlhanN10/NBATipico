// Nur vorhandene Karten filtern. Die Daten selbst kommen aus MariaDB.
const search = document.querySelector('#search');
const conference = document.querySelector('#division');
const cards = document.querySelectorAll('[data-name]');

function filterTeams() {
    const term = search.value.trim().toLowerCase();
    let visible = 0;
    for (const card of cards) {
        const match = card.dataset.name.toLowerCase().includes(term);
        const region = !conference.value || card.dataset.conf === conference.value;
        card.hidden = !(match && region);
        if (!card.hidden) visible++;
    }
    document.querySelector('#count').textContent = visible + ' von ' + cards.length + ' Teams';
}

if (search) {
    search.addEventListener('input', filterTeams);
    conference.addEventListener('change', filterTeams);
    filterTeams();
}

// Versehentliches Löschen bei der Bearbeitung vermeiden.
document.querySelectorAll('button[value="delete"]').forEach(button => {
    button.addEventListener('click', event => {
        if (!confirm('Diese Notiz endgültig löschen?')) event.preventDefault();
    });
});
