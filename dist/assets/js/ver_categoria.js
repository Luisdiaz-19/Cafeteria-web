function toggleSubmenu(element) {
  const submenu = element.querySelector('.submenu');
  const arrow = element.querySelector('.dropdown-arrow');
  submenu.classList.toggle('show');
  element.classList.toggle('active');
}