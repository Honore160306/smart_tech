document.addEventListener("DOMContentLoaded", () => {
  const form = document.querySelector("#registerForm");
  if (!form) return;

  const statusBox = document.querySelector("#formStatus");
  const submitBtn = document.querySelector("#submitBtn");

  const map = {
    nom: { input: "#nom", err: "#nomError" },
    prenom: { input: "#prenom", err: "#prenomError" },
    email: { input: "#email", err: "#emailError" },
    password: { input: "#password", err: "#passwordError" },
    confirm_password: { input: "#confirm_password", err: "#confirmPasswordError" },
    telephone: { input: "#telephone", err: "#telephoneError" },
    adresse: { input: "#adresse", err: "#adresseError" },
    id_role: { input: "#id_role", err: "#roleError" },
  };

  function afficherStatut(type, msg) {
    if (!statusBox) return;
    if (!msg) {
      statusBox.className = "alert d-none";
      statusBox.textContent = "";
      return;
    }
    statusBox.className = `alert alert-${type}`;
    statusBox.textContent = msg;
  }

  function effacerErreurs() {
    Object.keys(map).forEach((k) => {
      const input = document.querySelector(map[k].input);
      const err = document.querySelector(map[k].err);
      input.classList.remove("is-invalid", "is-valid");
      if (err) err.textContent = "";
    });
    afficherStatut(null, "");
  }

  function appliquerResultatServeur(data) {
    if (data.values && data.values.telephone) {
      document.querySelector("#telephone").value = data.values.telephone;
    }

    Object.keys(map).forEach((k) => {
      const input = document.querySelector(map[k].input);
      const err = document.querySelector(map[k].err);
      const msg = (data.errors && data.errors[k]) ? data.errors[k] : "";

      if (msg) {
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        if (err) err.textContent = msg;
      } else {
        input.classList.remove("is-invalid");
        input.classList.add("is-valid");
        if (err) err.textContent = "";
      }
    });

    if (data.errors && data.errors._global) {
      afficherStatut("warning", data.errors._global);
    }
  }

  async function validerEnLigne() {
    const fd = new FormData(form);
    const res = await fetch("/api/valider/inscription", {
      method: "POST",
      body: fd,
      headers: { "X-Requested-With": "XMLHttpRequest" },
    });
    if (!res.ok) throw new Error("Erreur serveur lors de la validation.");
    return res.json();
  }

  form.addEventListener("submit", async (e) => {
    e.preventDefault();
    effacerErreurs();

    // Désactive le bouton pour éviter le double envoi
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.textContent = "Envoi en cours...";
    }

    try {
      const data = await validerEnLigne();
      appliquerResultatServeur(data);

      if (data.ok) {
        afficherStatut("success", "Validation OK ✅ Envoi en cours...");
        form.submit();
      } else {
        afficherStatut("danger", "Veuillez corriger les erreurs.");
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.textContent = "S'inscrire";
        }
      }
    } catch (err) {
      afficherStatut("warning", err.message || "Une erreur est survenue.");
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.textContent = "S'inscrire";
      }
    }
  });

  Object.keys(map).forEach((k) => {
    document.querySelector(map[k].input).addEventListener("blur", async () => {
      try {
        const data = await validerEnLigne();
        appliquerResultatServeur(data);
      } catch (_) {}
    });
  });
});
