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