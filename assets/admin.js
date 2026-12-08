// Delegované listenery – fungují i pro obsah načtený přes Turbo a registrují se jen jednou.
document.addEventListener('click', (event) => {
    const target = event.target;

    // přidání dovednosti do kolekce
    const addButton = target.closest('[data-skill-add]');
    if (addButton) {
        const collection = addButton.closest('form')?.querySelector('[data-skill-collection]');
        if (collection) addSkill(collection);
        return;
    }

    // odebrání dovednosti
    const removeButton = target.closest('[data-skill-remove]');
    if (removeButton) {
        removeButton.closest('.skill-item')?.remove();
        return;
    }

    // zavření flash zprávy
    const flashClose = target.closest('[data-flash-close]');
    if (flashClose) {
        flashClose.closest('.flash')?.remove();
        return;
    }

    // mobilní menu
    const menuToggle = target.closest('[data-admin-menu-toggle]');
    if (menuToggle) {
        const open = menuToggle.getAttribute('aria-expanded') !== 'true';
        menuToggle.setAttribute('aria-expanded', String(open));
        document.body.classList.toggle('admin-menu-open', open);
    }
});

function addSkill(collection) {
    // další volný index = nejvyšší existující + 1 (po odebrání položek by počet kolidoval)
    const indexes = Array.from(collection.querySelectorAll('input[name]'))
        .map(input => Number(input.name.match(/\[skills\]\[(\d+)\]/)?.[1]))
        .filter(Number.isFinite);
    const index = indexes.length ? Math.max(...indexes) + 1 : 0;

    const template = document.createElement('template');
    template.innerHTML = collection.dataset.prototype.replace(/__name__/g, index).trim();
    const item = template.content.firstElementChild;

    collection.appendChild(item);
    item.querySelector('input')?.focus();
}

// Enter v poli dovednosti přidá další řádek místo odeslání formuláře
document.addEventListener('keydown', (event) => {
    if (event.key !== 'Enter') return;
    const input = event.target.closest('.skill-item input');
    if (!input) return;

    event.preventDefault();
    const collection = input.closest('[data-skill-collection]');
    if (collection) addSkill(collection);
});
