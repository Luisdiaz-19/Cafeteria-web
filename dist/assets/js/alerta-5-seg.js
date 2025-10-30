function toggleSubmenu(element) {
  const submenu = element.querySelector('.submenu');
  const arrow = element.querySelector('.dropdown-arrow');
  submenu.classList.toggle('show');
  element.classList.toggle('active');
}

// Ocultar automáticamente la alerta después de 5 segundos
setTimeout(() => {
  const alerta = document.querySelector('.alert');
  if (alerta) {
    alerta.style.transition = "opacity 0.5s ease-out";
    alerta.style.opacity = 0;
    setTimeout(() => alerta.remove(), 500);
  }
}, 5000);