document.addEventListener("DOMContentLoaded", () => {
  const formulaires = document.querySelectorAll("form[data-filter-form]");
  const cleFocus = "smarttech_focus_search";

  formulaires.forEach((form) => {
    const champRecherche = form.querySelector("[data-debounce-search]");
    let timer = null;

    if (champRecherche) {
      champRecherche.dataset.lastValue = champRecherche.value.trim();

      if (champRecherche.id && sessionStorage.getItem(cleFocus) === champRecherche.id) {
        sessionStorage.removeItem(cleFocus);
        champRecherche.focus();
        const len = champRecherche.value.length;
        if (typeof champRecherche.setSelectionRange === "function") {
          champRecherche.setSelectionRange(len, len);
        }
      }

      const delai = parseInt(champRecherche.dataset.debounceMs || "350", 10);

      champRecherche.addEventListener("input", () => {
        if (timer) {
          clearTimeout(timer);
        }
        timer = setTimeout(() => {
          const valeurActuelle = champRecherche.value.trim();
          if (valeurActuelle === champRecherche.dataset.lastValue) {
            return;
          }
          if (champRecherche.id) {
            sessionStorage.setItem(cleFocus, champRecherche.id);
          }
          form.submit();
        }, delai);
      });

      champRecherche.addEventListener("keydown", (e) => {
        if (e.key === "Enter") {
          if (timer) {
            clearTimeout(timer);
          }
          if (champRecherche.id) {
            sessionStorage.setItem(cleFocus, champRecherche.id);
          }
        }
      });
    }

    form.querySelectorAll("[data-auto-submit]").forEach((champ) => {
      champ.addEventListener("change", () => {
        if (timer) {
          clearTimeout(timer);
        }
        form.submit();
      });
    });
  });
});
