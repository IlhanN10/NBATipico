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
    document.querySelector('#empty').hidden = visible > 0;
    document.querySelector('#reset').hidden = !search.value && !conference.value;
    document.querySelector('#count').textContent = visible + ' von ' + cards.length + ' Teams';
}

if (search) {
    // Die URL hält die Auswahl beim Speichern und beim Zurückgehen fest.
    const url = new URL(location.href);
    search.value = (url.searchParams.get('q') || '').slice(0, 80);
    const region = url.searchParams.get('conference');
    conference.value = ['East', 'West'].includes(region) ? region : '';

    function updateFilters() {
        url.search = '';
        if (search.value) url.searchParams.set('q', search.value);
        if (conference.value) url.searchParams.set('conference', conference.value);
        history.replaceState(null, '', url);
        filterTeams();
    }

    search.addEventListener('input', updateFilters);
    conference.addEventListener('change', updateFilters);
    document.querySelector('#reset').addEventListener('click', () => {
        search.value = '';
        conference.value = '';
        updateFilters();
        search.focus();
    });
    filterTeams();
}

// Versehentliches Löschen bei der Bearbeitung vermeiden.
document.querySelectorAll('button[value="delete"]').forEach(button => {
    button.addEventListener('click', event => {
        if (!confirm('Diese Notiz endgültig löschen?')) event.preventDefault();
    });
});

// Bereits im Formular erklären, warum eine reine Leerzeicheneingabe nicht reicht.
document.querySelectorAll('textarea').forEach(area => {
    area.addEventListener('input', () => {
        area.setCustomValidity(area.value && !area.value.trim() ? 'Bitte gib einen Text ein.' : '');
    });
});
