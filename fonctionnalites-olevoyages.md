# Olé Voyages — Fonctionnalités et corrections restantes

Cette fiche reprend le contrôle du 19 décembre 2026 sur le site de test. Les références correspondent au cahier du 16 décembre. Les cases servent à suivre la validation de chaque point.

## Huit corrections à vérifier sur le site de test

- [ ] **A7 — Contacter l’agence sur WhatsApp.** Sur toutes les pages, afficher un bouton rond vert, fixe en bas à droite et visible pendant le défilement. Vérifier sur mobile et ordinateur que le [lien WhatsApp](https://wa.me/212661924816?text=Bonjour%2C%20je%20souhaite%20des%20informations) ouvre une conversation avec le +212 661 924 816 et préremplit « Bonjour, je souhaite des informations ».

- [ ] **B3 — Présenter les trois engagements de l’agence.** Sous l’image d’ouverture de l’accueil, remplacer le bandeau actuel par trois mentions accompagnées chacune d’une icône. Afficher une seule fois « Depuis 2013 », « Agence au Maârif, Casablanca » et « Vol inclus, accompagnement de A à Z ». Supprimer le doublon « Pionnier du voyage organisé ».

- [ ] **B8 — Comparer les croisières.** Sur l’accueil, chaque carte « Nos croisières » doit afficher « À partir de X DH / personne », « Prochain départ : JJ/MM/AAAA », la durée et l’étiquette de l’offre. Reprendre la présentation des cartes « Nos Bons Plans » et utiliser les données de chaque croisière.

- [ ] **B9 — Illustrer les bons plans.** Afficher sur chaque carte « Nos Bons Plans » une photo de la destination correspondante, au format paysage et d’au moins 800 pixels de large.

- [ ] **C8 et C9 — Corriger les libellés des croisières.** Sur `/tour/837` et toutes les autres fiches de croisière, remplacer « Excludes de l’offre » par « Non inclus dans l’offre » et « cabine éxterieur » par « cabine extérieure ».

- [ ] **C11 — Harmoniser l’itinéraire de la croisière en Méditerranée.** Sur `/tour/837`, au jour 8, afficher « Marseille, France – Casablanca, Maroc » avec le même tiret long qu’au jour 1.

- [ ] **C15 et A9 — Corriger le nom de l’aéroport et les apostrophes.** Sur `/tour/794` (Malaisie), au jour 1, afficher « Départ de l’aéroport Mohammed V ». Rechercher sur tout le site les occurrences de « Mohammed 5 » et les apostrophes remplacées par un accent grave après la lettre l. Corriger chaque occurrence concernée.

- [ ] **C7 et D8 — Décrire les photos.** Sur l’accueil et les fiches de voyage, renseigner l’attribut `alt` de chaque photo avec une description propre à l’image. Vérifier en particulier les cartes de croisière et la galerie Costa del Sol. Utiliser « Plage de Torremolinos, Costa del Sol » uniquement si la photo montre cette plage.

## Neuvième point en attente de l’agence

**C2 — Afficher l’acompte par voyage.** Conserver « Contactez-nous pour connaître le montant de l’acompte » tant que le montant du voyage reste inconnu. Dès que l’agence le communique, afficher « Réservez votre place avec X DH d’acompte » en remplaçant X par le montant fourni pour ce voyage.

## Mise en ligne sur www.olevoyages.ma

- [ ] **D6 — Vérifier les redirections permanentes.** Contrôler que chaque ancienne adresse numérique et chaque variante en majuscules renvoie un statut HTTP 301 vers la nouvelle adresse du voyage correspondant. Pour Costa del Sol, tester `/tour/498` et `/tour/LA-COSTA-DEL-SOL` vers `/voyage-organise-costa-del-sol`. Vérifier le statut et la destination de la première réponse HTTP.
- [ ] **Après publication — Soumettre le plan du site.** Vérifier que `sitemap.xml` contient les nouvelles adresses, puis le soumettre dans Google Search Console.
