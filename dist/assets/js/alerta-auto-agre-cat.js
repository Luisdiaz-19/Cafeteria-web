// Cerrar alertas automáticamente
setTimeout(() => {
  const alerta = document.querySelector('.alert');
  if (alerta) alerta.remove();
}, 5000);