const menu_btn = document.getElementById('menu_btn');
const nav_links = document.getElementById('nav_links');
const menu_btn_icon = menu_btn.querySelector('i');

menu_btn.addEventListener('click', () => {
    nav_links.classList.toggle('open');
});