// Menu mobile
(function () {
  var tombol = document.getElementById('navToggle');
  var menu = document.getElementById('navMenu');
  if (!tombol || !menu) return;
  tombol.addEventListener('click', function () {
    var buka = menu.classList.toggle('open');
    tombol.setAttribute('aria-expanded', buka ? 'true' : 'false');
  });
})();

// Konfirmasi sebelum menghapus (formulir dengan atribut data-konfirmasi)
document.addEventListener('submit', function (ev) {
  var f = ev.target;
  if (f && f.getAttribute && f.getAttribute('data-konfirmasi')) {
    if (!window.confirm(f.getAttribute('data-konfirmasi'))) {
      ev.preventDefault();
    }
  }
});
