#### Analysis document

- Introcution
La performance d’une page web est essentielle pour garantir une bonne expérience utilisateur et maximiser le chiffre d’affaires de l'entreprise. Une page lente réduit significativement le trafic et le taux de conversion.

La page Carousel est stratégique, car elle présente des produits clés de la boutique. Après une refonte du site web, le trafic sur cette page est très faible, ce qui peut être dû à des problèmes de performances coté serveur ou coté client.

L’objectif de cette étude est d’identifier les causes des faibles performances, de proposer des solutions concrètes et de mettre en œuvre des correctifs pour améliorer le chargement de la page.

Dans notre cas, le serveur dispose de ressources limitées (2 cœurs CPU et 2 Go de RAM), ce qui rend l’optimisation du code et des requêtes indispensables.

- Hypothèse
Avant d’effectuer des tests, plusieurs hypothèses peuvent expliquer les mauvaises performances de la page Carousel :
    - Les requêtes SQL utilisées pour récupérer les éléments du carousel sont trop lentes ou non optimisées
    - Le carousel charge un grand nombre d’images lourdes
    - L’absence de cache oblige le serveur à recalculer les données à chaque requête
    - Trop de données sont envoyées au navigateur, ce qui ralentit l’affichage

L’application étant développée avec Symfony et postgresql, certaines mauvaises pratiques peuvent entraîner des problèmes de performance. Doctrine peut générer un grand nombre de requêtes SQL

Côté frontend, le chargement de nombreuses images non optimisées dans le carousel peut augmenter le temps de chargement de la page.

- tests and measurements
    - Métriques
        - Temps serveur :67816 ms
        - Nombre de requêtes sql : 164
        - Temps de requêtes(Query Time) : 6235.04 ms
        - Temps de rendu : 53782 ms
        - Utilisation maximale de la mémoire : 10 Mib
        - Time to first byte(TTFB) : 16.40 s
        - Larguest ContentFull Paint(LCP) : 18.84s

    Les mesures effectuées montrent que le temps de réponse du serveur dépasse 900 ms, dont une grande partie est due aux requêtes SQL.
    Plus de 100 requêtes sont exécutées pour afficher la page, ce qui confirme un problème de surcharge côté base de données.

    L’analyse de Chrome devTools et Lighthouse indique un First Contentful Paint(LCP) supérieur à 10 secondes, principalement causé par le chargement d’images lourdes dans le carousel.

    - Les outils
    L’analyse des performances a été réalisée sans accès direct au serveur de production.
    Les tests ont été effectués à partir du code source et de la base de données, à l’aide des outils suivants :

        - Symfony Profiler pour analyser le temps de génération de la page
        - Google Lighthouse et PageSpeed Insights  pour analyser les performances côté client
    

- solutions proposées
    - Backend – Symfony / PostgreSQL
        Optimiser les requêtes Doctrine
        Limiter les données récupérées
        Ajouter des index SQL
        Activer le cache Symfony

    - Font-end – Tailwind CSS et Images
        Lazy loading des images
        Compression des images
        Limiter le nombre d’éléments du carousel

Plusieurs solutions de programmation peuvent être mises en place pour reduire le temps de latence.
Côté back-end, il est nécessaire d’optimiser les requêtes Doctrine en limitant les données récupérées et en évitant les requêtes inutiles. 
Côté front-end, l’utilisation du lazy loading pour les images du carousel et la compression des fichiers permettent de réduire le temps de chargement de la page.

- Conclusion
L’analyse de la page carousel a permis d’identifier plusieurs problèmes de performance, principalement liés aux requêtes SQL et au chargement des images.
Les solutions proposées permettent de réduire le temps de chargement de la page et d’améliorer l’expérience utilisateur, ce qui peut avoir un impact positif sur le trafic et le chiffre d’affaires.







