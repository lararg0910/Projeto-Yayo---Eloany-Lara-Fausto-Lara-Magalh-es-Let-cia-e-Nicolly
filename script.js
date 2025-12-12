// Mobile menu open/close
const openMenu = document.getElementById('openMenu');
const closeMenu = document.getElementById('closeMenu');
const menu = document.getElementById('menu');

if (openMenu) openMenu.addEventListener('click', () => {
  menu.classList.add('active');
});

if (closeMenu) closeMenu.addEventListener('click', () => {
  menu.classList.remove('active');
});

// close menu when clicking outside (mobile)
document.addEventListener('click', (e) => {
  if (!menu) return;
  const isClickInside = menu.contains(e.target) || (openMenu && openMenu.contains(e.target));
  if (!isClickInside && menu.classList.contains('active')) {
    menu.classList.remove('active');
  }
});

// Botão de Voltar ao Topo
const btnTopo = document.getElementById('btnTopo');

window.addEventListener('scroll', () => {
  if (window.scrollY > 300) {
    btnTopo.style.display = 'flex';
  } else {
    btnTopo.style.display = 'none';
  }
});

btnTopo.addEventListener('click', () => {
  window.scrollTo({
    top: 0,
    behavior: 'smooth'
  });
});