</main>
<footer class="smart-footer">
  <div class="smart-footer-main">
    <a class="smart-footer-brand" href="/" aria-label="SmartTech, accueil">
      <span class="smart-brand-mark" aria-hidden="true">
        <svg viewBox="0 0 32 32" focusable="false"><path d="M16 2 29 9.5v13L16 30 3 22.5v-13L16 2Z" /><path d="m10 11 6-3.5 6 3.5v10l-6 3.5-6-3.5V11Z" /><path d="M13 16h6M16 13v6" /></svg>
      </span>
      <span><strong>Smart<span>Tech</span></strong><small>Matériel fait pour performer.</small></span>
    </a>
    <div class="smart-footer-promises">
      <span><b aria-hidden="true">✓</b> Livraison suivie</span>
      <span><b aria-hidden="true">✓</b> Paiement sécurisé</span>
      <span><b aria-hidden="true">✓</b> Conseil technique</span>
      <span><b aria-hidden="true">✓</b> Garantie 30 jours</span>
    </div>
    <div class="smart-footer-social" aria-label="Réseaux sociaux SmartTech">
      <span aria-label="Facebook"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 21v-7h2.5l.5-3h-3V9c0-.9.3-1.5 1.6-1.5H17V4.8c-.7-.1-1.6-.2-2.7-.2-2.7 0-4.5 1.6-4.5 4.6V11H7v3h2.8v7H14Z" /></svg></span>
      <span aria-label="Instagram"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5" /><circle cx="12" cy="12" r="4" /><circle cx="17.5" cy="6.5" r=".8" /></svg></span>
      <span aria-label="YouTube"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M22 8.2a2.8 2.8 0 0 0-2-2C18.2 5.7 12 5.7 12 5.7s-6.2 0-8 .5a2.8 2.8 0 0 0-2 2A29 29 0 0 0 1.5 12 29 29 0 0 0 2 15.8a2.8 2.8 0 0 0 2 2c1.8.5 8 .5 8 .5s6.2 0 8-.5a2.8 2.8 0 0 0 2-2 29 29 0 0 0 .5-3.8 29 29 0 0 0-.5-3.8ZM10 15.2V8.8l5.5 3.2-5.5 3.2Z" /></svg></span>
    </div>
  </div>
  <div class="smart-footer-bottom">
    <span>© <?= date('Y') ?> SmartTech. Tous droits réservés.</span>
    <nav aria-label="Liens de pied de page"><a href="/produits">Boutique</a><a href="/categories">Catégories</a><a href="/connexion">Mon compte</a></nav>
  </div>
</footer>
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
</body>
</html>
