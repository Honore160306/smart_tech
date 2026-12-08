# Commandes SQLite en une ligne (PowerShell + PHP PDO)

Toutes ces commandes s'exécutent en **une seule ligne** dans **PowerShell**, depuis la racine du projet (`smart_tech`).

> Base : `database/smart_tech.sqlite` · Schéma : `sql/schema.sql` · Données : `sql/seed.sql`

---

## 1. Créer la base SQLite à partir de `schema.sql`

```powershell
php -r "(new PDO('sqlite:database/smart_tech.sqlite'))->exec(file_get_contents('sql/schema.sql'));"
```

## 2. Charger les données de démonstration (`seed.sql`)

```powershell
php -r "(new PDO('sqlite:database/smart_tech.sqlite'))->exec('PRAGMA foreign_keys = ON;' . file_get_contents('sql/seed.sql'));"
```

## 3. Réinitialiser complètement la base (`schema.sql` + `seed.sql`)

```powershell
Remove-Item -Force -ErrorAction SilentlyContinue database/smart_tech.sqlite; php -r "(new PDO('sqlite:database/smart_tech.sqlite'))->exec(file_get_contents('sql/schema.sql') . file_get_contents('sql/seed.sql'));"
```

## 4. Lister toutes les tables

```powershell
php -r "print_r((new PDO('sqlite:database/smart_tech.sqlite'))->query('SELECT name FROM sqlite_master WHERE type=\'table\' AND name NOT LIKE \'sqlite_%\' ORDER BY name')->fetchAll(PDO::FETCH_COLUMN));"
```

## 5. Lire des données (`SELECT`)

```powershell
php -r "print_r((new PDO('sqlite:database/smart_tech.sqlite'))->query('SELECT u.id, u.nom, u.prenom, u.email, r.nom AS role, u.statut FROM utilisateur u JOIN role r ON r.id = u.id_role ORDER BY u.id')->fetchAll(PDO::FETCH_ASSOC));"
```

## 6. Ajouter un utilisateur (`INSERT` avec mot de passe haché)

```powershell
php -r "(new PDO('sqlite:database/smart_tech.sqlite'))->prepare('INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, telephone, id_role) VALUES (?, ?, ?, ?, ?, ?)')->execute(['Test', 'Alice', 'alice@gmail.com', password_hash('motdepasse123', PASSWORD_DEFAULT), '0340000000', 1]);"
```

## 7. Modifier une ligne (`UPDATE`)

```powershell
php -r "(new PDO('sqlite:database/smart_tech.sqlite'))->prepare('UPDATE utilisateur SET statut = ? WHERE email = ?')->execute([1, 'jean@gmail.com']);"
```

## 8. Supprimer une ligne (`DELETE`)

```powershell
php -r "(new PDO('sqlite:database/smart_tech.sqlite'))->prepare('DELETE FROM utilisateur WHERE email = ?')->execute(['alice@gmail.com']);"
```

## 9. Modifier la structure d'une table (`ALTER TABLE`)

```powershell
php -r "(new PDO('sqlite:database/smart_tech.sqlite'))->exec('ALTER TABLE produit ADD COLUMN actif INTEGER DEFAULT 1;');"
```

## 10. Générer une empreinte de mot de passe (`password_hash`)

```powershell
php -r "echo password_hash('mon_mot_de_passe', PASSWORD_DEFAULT) . PHP_EOL;"
```
