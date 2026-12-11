<script>
document.querySelectorAll('form').forEach((form) => {
  form.addEventListener('submit', () => {
    const bouton = form.querySelector('button[type="submit"]');
    if (bouton) {
      bouton.disabled = true;
      bouton.textContent = 'Chargement...';
    }
  });
});
</script>
</main>
</body>
</html>
