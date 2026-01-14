document.getElementById('userMenuBtn')?.addEventListener('click', () => {
    document.getElementById('userDropdown').classList.toggle('show');
});

document.getElementById('btnToggle')?.addEventListener('click', () => {
    document.getElementById('sidebar').classList.toggle('collapsed');
});
