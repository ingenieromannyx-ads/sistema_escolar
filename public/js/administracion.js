function toggleTheme() {
    document.body.classList.toggle('dark');

    localStorage.setItem(
        'modoOscuro',
        document.body.classList.contains('dark') ? 'activo' : 'inactivo'
    );
}

if (localStorage.getItem('modoOscuro') === 'activo') {
    document.body.classList.add('dark');
}
