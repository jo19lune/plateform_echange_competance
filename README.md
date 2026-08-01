# SkillShare — Plateforme collaborative de partage de compétences

Projet d'examen L3 réalisé en **Laravel 13** (Blade + Tailwind CSS) avec **PostgreSQL**.

SkillShare met en relation les membres d'une communauté : chacun présente ses compétences (offres), exprime ses besoins d'apprentissage (besoins), entre en contact via des **demandes d'échange**, discute dans une **messagerie intégrée**, puis **s'évalue mutuellement** après chaque échange.

---

## 1. Installation

Prérequis : PHP ≥ 8.3, Composer, Node.js, PostgreSQL.

```bash
# 1. Dépendances et environnement
composer install
copy .env.example .env          # ou : cp .env.example .env
php artisan key:generate

# 2. Base de données (configurer DB_* dans .env, ex. DB_DATABASE=skillshare)
php artisan migrate --seed

# 3. Assets frontend
npm install
npm run build                    # en développement : npm run dev

# 4. Stockage public des avatars
php artisan storage:link

# 5. Lancer l'application
php artisan serve                # http://localhost:8000
```

### Comptes de démonstration (seed)

| Rôle | E-mail | Mot de passe |
|---|---|---|
| Administrateur | `admin@skillshare.fr` | `motdepasse` |
| Membre (Emma) | `emma@skillshare.fr` | `motdepasse` |
| Membre (Lucas) | `lucas@skillshare.fr` | `motdepasse` |

> Les tests s'exécutent sur une base PostgreSQL dédiée `laravel_test` (voir `phpunit.xml`) :
> `php artisan test`

---

## 2. Architecture

Architecture **MVC** classique de Laravel, organisée par domaine :

```
app/
├── Http/
│   ├── Controllers/          # Contrôleurs membres & publics (auth, annuaire, échanges…)
│   │   └── Admin/            # Contrôleurs réservés aux administrateurs
│   ├── Middleware/           # Administrateur (garde des routes admin)
│   └── Requests/             # Form Requests : validation centralisée + messages FR
├── Models/                   # Eloquent : Utilisateur, Categorie, Competence,
│                             #   DemandeEchange, Message, Avis, Notification
└── Notifications/            # E-mail de réinitialisation de mot de passe
database/
├── migrations/               # Schéma relationnel (tables en français)
└── seeders/                  # Catégories, utilisateurs, compétences, échanges
resources/views/              # Blade : layout, composants, pages
routes/web.php                # 46 routes nommées, URLs en français
lang/fr/                      # Traductions de validation & pagination
```

### Choix de conception (justifications)

- **Tables et attributs en français** (`utilisateurs`, `competences`, `demandes_echange`, `mot_de_passe`…), cohérents avec le domaine métier. Seules les tables imposées par le framework (`sessions`, `cache`, `jobs`) restent en anglais.
- **Une seule table `competences` avec un attribut `type` (`offre`/`besoin`)** : une offre et un besoin sont structurellement identiques ; cette généralisation évite la duplication et simplifie l'annuaire, la recherche et les relations.
- **`demandes_echange`** relie deux utilisateurs autour d'une compétence et porte un cycle de vie explicite : `en_attente → acceptee → terminee` (ou `refusee`). C'est le pivot de la mise en relation : la messagerie n'est ouverte qu'après acceptation, et l'évaluation n'est possible qu'une fois l'échange terminé.
- **Un avis par participant et par échange** (contrainte `unique(demande_echange_id, auteur_id)`) : une seule évaluation par membre et par échange, ce qui garantit une note moyenne fiable. Le champ `est_signale` alimente la modération.
- **Sécurité** : hachage `bcrypt` des mots de passe, protection CSRF native, échappement XSS de Blade, validation serveur systématique via Form Requests (avec messages en français), vérification d'appartenance avant chaque écriture (`abort_unless`), rôles `membre`/`administrateur` contrôlés par le middleware `Administrateur`.
- **Intégrité** : clés étrangères avec `ON DELETE` cohérents (`cascade` pour les données dépendantes, `restrict` pour les catégories référencées), contraintes d'unicité et enums gérés par PostgreSQL.
- **Recherche** : filtres par catégorie, niveau, type et localisation, avec recherche plein texte insensible à la casse (portable SQLite/PostgreSQL).

---

## 3. Fonctionnalités

### Visiteur
- Accueil : présentation, catégories, dernières offres/besoins, « comment ça marche ».
- Annuaire public des compétences avec recherche + filtres (catégorie, niveau, type, localisation).
- Consultation des profils membres (compétences, besoins, note moyenne, avis).

### Membre (connecté)
- Compte : inscription (avec avatar facultatif), connexion, mot de passe oublié/réinitialisation (e-mail), modification du profil (bio, localisation, photo, mot de passe).
- Compétences : publication d'offres et de besoins (titre, catégorie, niveau, description), modification, suppression.
- Mise en relation : envoi de demandes d'échange (avec message), acceptation/refus, clôture de l'échange.
- Messagerie : conversation privée par échange accepté, notifications de nouveaux messages.
- Évaluation : note /5 + commentaire après échange terminé (une seule par échange), signalement d'un avis à la modération.
- Notifications : nouvelle demande, réponse à une demande, message reçu, avis reçu (page dédiée, marquage lu).

### Administrateur
- Tableau de bord (compteurs, derniers inscrits, catégories actives).
- Gestion des catégories (création, modification, suppression si vide).
- Gestion des utilisateurs (recherche, suspension, rétablissement, suppression).
- Modération des avis signalés (conservation ou suppression).

---

## 4. Modèle de données

```
utilisateurs ─┬──< competences : utilisateur_id (cascade)
              ├──< demandes_echange : emetteur_id / recepteur_id (cascade)
              └──< avis : auteur_id / cible_id (cascade)

categories ──< competences : categorie_id (restrict)

competences ──< demandes_echange : competence_id (cascade)

demandes_echange ──< messages : demande_echange_id (cascade)
                  └──< avis : demande_echange_id (cascade)

utilisateurs ──< notifications : utilisateur_id (cascade)
```

`jetons_reinitialisation` gère la réinitialisation des mots de passe (jeton haché, expiré après 60 minutes).

---

## 5. Outils de qualité

- **Tests** : 13 tests de bout en bout (Feature) couvrant inscription/connexion, CRUD compétences, cycle complet échange → messagerie → avis, contraintes métier, suspension de compte, modération et permissions admin. `php artisan test`
- **Style** : Laravel Pint (PSR-12). `vendor/bin/pint`
- **Pagination, validation et messages** entièrement en français (`lang/fr`).

---

## 6. Répartition en binôme (suggestion)

- **Binôme A — Backend / données** : migrations, modèles, Form Requests, contrôleurs, seeders, tests.
- **Binôme B — Frontend / UI** : layout Blade, composants (cartes, badges, avatars, étoiles), pages publiques/membre/admin, intégration Tailwind, versioning Git.
