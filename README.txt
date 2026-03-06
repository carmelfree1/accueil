═══════════════════════════════════════════
  AccueilPro — Registre des Entrées/Sorties
═══════════════════════════════════════════

PRÉREQUIS
─────────
- PHP 7.4+ avec extension PDO SQLite activée
- Serveur web : Apache, Nginx, ou PHP built-in server

INSTALLATION RAPIDE
────────────────────
1. Copier le dossier "accueil/" sur votre serveur
2. S'assurer que le dossier "data/" est accessible en écriture :
      chmod 775 data/
3. Ouvrir dans le navigateur : http://votre-serveur/accueil/

COMPTES PAR DÉFAUT
───────────────────
  Super Admin  →  admin    / admin123
  Agent accueil→  accueil  / accueil123
  (Changez les mots de passe après la 1ère connexion via "Comptes utilisateurs")

BASE DE DONNÉES
────────────────
La base SQLite est créée automatiquement dans :
  accueil/data/registre.db
Aucune configuration MySQL nécessaire.

STRUCTURE DES FICHIERS
───────────────────────
  index.php               → Page de connexion
  accueil.php             → Tableau de bord agent
  accueil_enregistrer.php → Enregistrer entrée/sortie
  accueil_jour.php        → Passages du jour (agent)
  accueil_print.php       → Impression journée
  admin.php               → Tableau de bord admin
  admin_liste.php         → Tous les passages
  admin_filtres.php       → Recherche & filtres avancés
  admin_comptes.php       → Gestion des comptes
  admin_print.php         → Impression / PDF
  includes/
    db.php                → Connexion SQLite + création tables
    auth.php              → Authentification & sessions
    header.php            → Layout commun (sidebar + nav)
    footer.php            → Pied de page
  data/
    registre.db           → Base de données SQLite (créée auto)

TEST EN LOCAL (sans serveur)
─────────────────────────────
  php -S localhost:8080 -t accueil/
  Puis ouvrir : http://localhost:8080

