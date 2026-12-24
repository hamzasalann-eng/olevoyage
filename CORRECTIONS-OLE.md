# Olé Voyages · suivi du 16 décembre 2026

Périmètre local uniquement. La base MySQL, les comptes externes et le serveur de production restent inchangés.

## Réception

| Points | Travail dans le projet | Reste à valider |
|---|---|---|
| A1–A4 | Métadonnées, menu et /comment-reserver | Vérifier les titres des anciennes pages secondaires |
| A5–A11 | Pied de page, WhatsApp, téléphones, orthographe et fenêtre de réponse | Contrôle visuel des variantes mobiles et des anciennes pages |
| B1–B6 | Menu, bandeau, formulaire unique, menu des destinations, À la carte | Migration des villes |
| B7 | Exclusion du séjour 838 du catalogue public | Fiche absente en local |
| B8–B9 | Cartes, durée, premier départ, WebP | 13 photos manquantes, bannière générique temporaire |
| B10–B11 | Note datée du cahier, lien de recherche Maps, paiement | Fournir le lien direct et trois avis autorisés dans config/voyages.php |
| C1–C7 | Fiches, dates, acompte, WhatsApp, suggestions, photos | Renseigner les acomptes. Affiner les descriptions de chaque photo |
| C8–C12 | Corrections du modèle et de la formule pour 837 | Importer et contrôler le contenu réel de 837 |
| C13–C15 | Masquage des dates invalides et passées, tableaux, corrections Malaisie | Dates et prix 2027 validés par l’agence |
| D1–D4 | Accueil, fiches et destinations | Les variantes de logo du thème mobile et ordinateur restent distinctes |
| D5–D8 | Correspondances dans config/voyages.php et redirections | Comparer avec les identifiants en production avant activation. Ajouter chaque nouveau séjour à la table des adresses et à ses destinations |
| E1 | Aucune opération externe | Export Search Console sur 12 mois, Maroc et tous pays, accès nominatif |
| E2 | Procédure ci-dessous | Sauvegarde complète et exercice de restauration avant déploiement |
| E3–E4 | Middleware Laravel sur les hôtes du cahier | Contrôler HTTPS, proxy, fichiers statiques, hôte mail et messagerie sur le serveur |
| E5–E6 | Sitemap, robots, agence et fil d’Ariane JSON-LD | Soumission Search Console et validation Google |
| F1 | Dates, programme, inclusions, formalités et réservation | Relire les jours détectés dans les anciens programmes HTML et les formalités de chaque itinéraire |
| F2.1–F2.6 | Pages permanentes, FAQ, liens et départs futurs | Valider les textes et les itinéraires avec l’agence |
| F3.1–F3.6 | WebP, images adaptatives, cache et compression Apache | PageSpeed mobile avant/après, modules serveur, mesures réelles et photos manquantes |
| G1.1–G1.5 | Choix des cookies et événements dataLayer sans données de formulaire | Contrôler GTM, GA4, confidentialité, DebugView et événements clés sur le compte |
| G2 | Tableau de suivi dans suivi-seo.csv | Compléter les chiffres avec les exports réels |
| H1–H6 | Liste, rédaction avec Markdown, aperçu, brouillon, publication, alias, offres et sitemap | Migration requise. Accès admin, manager ou editeur. Tester les droits dans l’équipe, fournir les photos WebP et les articles approuvés. Aucun article fictif publié |

## Préparation de la mise en ligne

1. Conserver une copie privée datée du projet complet, du fichier .env, des médias et un export cohérent MySQL. Vérifier la restauration sur un environnement isolé. Comparer les anciens liens au catalogue de production.
2. Sur une copie de recette, lancer `php artisan migrate --path=database/migrations/2026_12_16_120000_catalogue_guides.php`. Cette migration ajoute le champ acompte et les guides et rectifie trois noms de ville. Les anciens noms ne sont pas rétablis par down().
3. Régénérer les photos avec `php -d extension=gd -d memory_limit=512M tools/catalogue-images.php`. Les identifiants manquants sont 731, 799, 800, 801, 803, 804, 806, 808, 809, 810, 811, 812 et 813.
4. Exécuter `php -d memory_limit=512M tools/check-catalogue.php` sur la copie locale. Les contrôles des fiches reposent sur le jeu de données du 16 décembre. Le test de migration utilise SQLite en mémoire. Vérifier aussi /gestion/guides, la recherche, l’affichage mobile et une réservation de test sans paiement réel.
5. En cas d’incident, suspendre les écritures, sauvegarder les nouvelles demandes, restaurer ensemble le code, les médias et la base de la même sauvegarde, purger les caches Laravel, vérifier les pages et rapprocher les demandes avant réouverture.
