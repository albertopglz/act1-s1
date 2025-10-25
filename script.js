document.querySelectorAll('.agregar-carrito').forEach(btn => {
    btn.addEventListener('click', (e) => {
        e.preventDefault();
        alert('Producto agregado al carrito!');
    });
});
