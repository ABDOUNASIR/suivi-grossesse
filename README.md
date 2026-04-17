# Suivi Grossesse

Une application Laravel francophone pour accompagner la grossesse avec un tableau de bord personnalisé, un journal quotidien, un compteur de coups de pied, un chronomètre de contractions et des check-lists maternité.

## Présentation

Cette application vise à aider une future maman à suivre sa grossesse au quotidien. Elle combine :

- un tableau de bord de grossesse (âge gestationnel, jours avant la DPA, conseils par semaine et calendrier médical),
- un journal quotidien de suivi (poids, hydratation, symptômes, humeur, notes),
- un compteur de coups de pied avec démarrage, incrémentation et fin de session,
- un chronomètre de contractions avec enregistrement automatique des contractions et alerte basée sur la règle 5-1-1,
- une check-list maternité pré-remplie et personnalisable,
- une page de profil et un formulaire de grossesse pour stocker les informations médicales et de contact.

## Fonctionnalités principales

### 1. Tableau de bord

- Affiche la grossesse active de l'utilisateur.
- Calcule l'âge gestationnel en semaines et les jours restants avant la date prévue d'accouchement.
- Propose un contenu éducatif adapté à la semaine de grossesse.
- Génère un calendrier médical avec les échographies principales et les visites prénatales.

### 2. Journal quotidien

- Enregistre un suivi quotidien par date.
- Permet de noter le poids, la consommation d'eau, l'humeur, les symptômes et des notes libres.
- Calcule la variation de poids par rapport au poids pré-grossesse.

### 3. Compteur de coups de pied

- Démarre une session de comptage.
- Incrémente le nombre de coups de pied détectés.
- Arrête et conserve la session.

### 4. Chronomètre de contractions

- Gère les sessions de contractions.
- Enregistre chaque contraction avec heure de début et de fin.
- Calcule la durée des contractions.
- Détecte la règle 5-1-1 pour indiquer une alerte si les contractions sont :
  - ≥ 45 secondes de durée moyenne,
  - espacées de 3 à 6 minutes,
  - au moins 3 contractions dans la dernière heure.

### 5. Check-lists maternité

- Génère automatiquement une liste d'objets à préparer pour la valise de maman, celle du bébé et les documents administratifs.
- Permet de cocher/décocher les éléments.
- Sauvegarde l'état de la check-list par grossesse.

### 6. Gestion de la grossesse

- Formulaire de saisie des données de grossesse : DDR, DPA, prénom du bébé, taille, poids pré-grossesse et téléphone d'urgence.
- Calcul automatique de la date prévue d'accouchement lorsque seule la date des dernières règles est fournie.

## Architecture du projet

### Routes principales (`routes/web.php`)

- `/` : page d'accueil ou redirection vers le dashboard si connecté.
- `/dashboard` : tableau de bord principal.
- `/journal/{date?}` : édition et mise à jour du journal quotidien.
- `/kicks` : affichage des sessions de coups de pied.
- `/kicks/start` : démarrage d'une session de kicks.
- `/kicks/increment` : incrémentation d'un kick.
- `/kicks/end` : fin de session de kicks.
- `/contractions` : affichage de la session de contractions.
- `/contractions/start` : démarrage/initialisation d'une session de contractions.
- `/contractions/record` : enregistrement de début/fin d'une contraction.
- `/contractions/end` : fin de la session de contractions.
- `/checklists` : affichage des check-lists.
- `/checklists/{item}/toggle` : bascule d'un élément de check-list.
- `/pregnancy` : édition et mise à jour des données de grossesse.
- `/profile` : gestion du profil utilisateur.

### Contrôleurs

- `DashboardController` : prépare les données de grossesse, le contenu éducatif et le calendrier médical.
- `DailyLogController` : gère l'édition et la sauvegarde du journal quotidien.
- `KickSessionController` : gère la création, l'incrémentation et la clôture des sessions de coups de pied.
- `ContractionSessionController` : gère l'enregistrement des contractions, la session active et l'alerte 5-1-1.
- `ChecklistController` : initialise les éléments de check-list et gère leur sélection.
- `PregnancyController` : affiche et met à jour les informations médicales de la grossesse.
- `ProfileController` : gère l'édition, la mise à jour et la suppression du profil utilisateur.

### Modèles

- `Pregnancy` : représente la grossesse et stocke les dates importantes, le poids, la taille, le prénom du bébé et le contact d'urgence.
- `DailyLog` : stocke le suivi journalier lié à une grossesse.
- `KickSession` : conserve les sessions de comptage de coups de pied.
- `ContractionSession` : stocke les sessions de contractions et l'état d'alerte 5-1-1.
- `Contraction` : enregistre chaque contraction individuelle.
- `ChecklistItem` : représente un élément de check-list associé à une grossesse.

### Support éducatif

- `App\Support\PregnancyEducation` : fournit du contenu éducatif par semaine de grossesse et génère un calendrier médical dynamique.

## Installation

1. Copier le fichier d'environnement :

```bash
cp .env.example .env
```

2. Installer les dépendances PHP :

```bash
composer install
```

3. Installer les dépendances JavaScript :

```bash
npm install
```

4. Générer la clé d'application :

```bash
php artisan key:generate
```

5. Configurer la base de données dans `.env`.

6. Lancer les migrations :

```bash
php artisan migrate
```

7. Compiler les assets :

```bash
npm run build
```

8. Démarrer le serveur de développement :

```bash
php artisan serve
```

## Utilisation

- S'inscrire ou se connecter via le système d'authentification Laravel.
- Compléter les informations de grossesse sur `/pregnancy`.
- Utiliser `/dashboard` pour visualiser l'état de la grossesse et les recommandations.
- Alimenter le journal quotidien depuis `/journal`.
- Démarrer et suivre les sessions de kicks depuis `/kicks`.
- Chronométrer les contractions depuis `/contractions`.
- Gérer les listes de préparation à la maternité depuis `/checklists`.

## Bonnes pratiques

- Cette application est conçue pour un seul utilisateur connecté à la fois.
- Les données de grossesse sont liées à l'utilisateur authentifié.
- Les check-lists sont initialisées automatiquement au premier accès et peuvent être personnalisées.

## Licence

Ce projet utilise la licence MIT.
