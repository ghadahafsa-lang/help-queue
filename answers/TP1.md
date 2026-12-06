EX 1:
Les fichiers `.env` et le dossier `vendor/` n’apparaissent pas 
sur GitHub parce qu’ils sont exclus par le fichier `.gitignore`. Le fichier `.env` contient des informations sensibles qui doivent rester privées, tandis que le dossier `vendor/` contient les dépendances PHP qui peuvent être réinstallées avec Composer grâce aux fichiers de configuration du projet.
EX 2:
Route::get('/', function () {
    return view('welcome');
});
DB_CONNECTION=sqlite
3 fichiers de migrations 
Fillable: 'name', 'email', 'password'
EX 3 
J'obtiens une erreur 404 Not Found, car l'adresse /helo ne correspond à aucune route définie dans le fichier routes/web.php. La route définie est /hello.
EX 4
La deuxième adresse ne fonctionne pas car la route /hello/{name} accepte un seul paramètre. L'adresse /hello/a/b contient deux segments après /hello. Laravel retourne donc une erreur 404.
EX 5
Pour la deuxième adresse, les balises HTML `<marquee>` apparaissent dans le résultat ou peuvent être interprétées par le navigateur.

On en déduit que `{{ }}` dans Blade permet d'afficher une valeur tout en échappant les caractères HTML, afin d'éviter l'exécution du code HTML et de prévenir les attaques XSS
EX 7
La table `tickets` contient "7 colonnes" : `id`, `name`, `topic`, `description`, `status`, `created_at` et `updated_at`.

Les colonnes `created_at` et `updated_at` n'ont pas été écrites individuellement. Elles sont créées automatiquement par la ligne `$table->timestamps();` dans le fichier de migration.
EX 8
   Error  Class "Ticket" not found.
EX 9
Mon ticket porte le numéro 4, car il a été créé après les trois tickets précédents. Les tickets sont numérotés selon leur ordre de création dans la base de données.
BONUS 
Pour `/tickets/999`, Laravel affiche une erreur "404 Not Found", car aucun ticket portant cet identifiant n'existe dans la base de données. Le Route Model Binding permet à Laravel de détecter automatiquement l'absence du ticket.
Questions de fin de TP
1: La requête passe par les fichiers suivants, dans cet ordre :

1. `routes/web.php` : définit la route `/tickets`.
2. `app/Http/Controllers/TicketController.php` : la méthode `index()` récupère les tickets depuis la base de données.
3. `app/Models/Ticket.php` : représente le modèle Ticket et permet l'interaction avec la base de données.
4. `resources/views/tickets/index.blade.php` : affiche la liste des tickets à l'utilisateur.

2: Une migration permet de créer, modifier ou supprimer la structure d'une table de base de données à l'aide du code. Elle est préférable à une table créée à la main, car elle est versionnée, reproductible et facilite le partage de la structure entre plusieurs développeurs ou environnements.
3: `Ticket::create(...)` échouait parce que Laravel protège les modèles contre l'affectation de masse (*Mass Assignment*). La propriété `$fillable` permet de définir explicitement les attributs autorisés à être remplis lors de la création d'un ticket.