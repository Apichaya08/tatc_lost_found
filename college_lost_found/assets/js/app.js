function toggleTheme() {
  const dark = document.documentElement.classList.toggle('dark');
  localStorage.setItem('college-lf-theme', dark ? 'dark' : 'light');
}
(function () {
  const saved = localStorage.getItem('college-lf-theme');
  if (saved === 'dark') document.documentElement.classList.add('dark');
})();
