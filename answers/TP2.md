# TP2 - Laravel
EX1: 
Question 1
Les noms des tickets sont différents, car la Factory utilise Faker pour générer des données aléatoires. À chaque exécution, de nouveaux noms et descriptions sont créés.
EX2:
La page affiche une erreur 404 Not Found, car le ticket 999 n'existe pas dans la base de données.
EX3 :
La page affiche une erreur 404 Not Found. La route `/tickets/{ticket}` est examinée avant la route `/tickets/create`. Le mot « create » est interprété comme un identifiant de ticket. Comme ce ticket n’existe pas dans la base de données, Laravel retourne une erreur 404.
EX4 :
Après avoir supprimé temporairement la directive @csrf du formulaire, puis soumis à nouveau le formulaire, j'ai obtenu l'erreur 419 – Page Expired.

Cette erreur indique que le jeton CSRF est absent ou invalide. Le jeton @csrf protège l'application contre les attaques de type CSRF, qui consistent à faire exécuter des requêtes non autorisées à l'insu de l'utilisateur authentifié.
EX 5:
1: The name field is required.
 The topic field is required.
 2: The topic field is required.
 3: The selected topic is invalid.
 Q5:
Dans le deuxième essai, le nom saisi reste affiché dans le champ « Your name » après l’échec de la validation. La partie de la vue responsable est value="{{ old('name') }}". La fonction old('name') permet de récupérer l’ancienne valeur saisie par l’utilisateur.
 Q6:
 Il faut toujours valider côté serveur car les données envoyées par le client peuvent être modifiées à l'aide des outils de développement du navigateur. La validation serveur garantit que seules les valeurs autorisées sont acceptées, même si le formulaire a été manipulé.
 EX 6:
  _token : généré par @csrf. Il protège le formulaire contre les attaques CSRF.
 _method : généré par @method('DELETE'). Il permet à Laravel de reconnaître la requête comme une requête DELETE, même si le formulaire HTML utilise POST.
 EX 7:
 GET|HEAD   tickets ... tickets.index › TicketController@index
  POST       tickets ... tickets.store › TicketController@store
  GET|HEAD   tickets/create tickets.create › TicketController@…
  GET|HEAD   tickets/{ticket} tickets.show › TicketController@…
  DELETE     tickets/{ticket} tickets.destroy › TicketControll…
Q8 : Avant, les routes étaient déclarées individuellement. Après l’utilisation de `Route::resource()`, les cinq routes sont générées automatiquement : `index`, `create`, `store`, `show` et `destroy`.
Les noms des routes et les actions associées au contrôleur restent identiques. La déclaration est plus courte et le code plus organisé.

`Route::resource()` fonctionne sans modifier `TicketController`, car il associe automatiquement chaque route à la méthode correspondante du contrôleur.
 Questions de fin de TP
Q1: La route `/tickets/{ticket}` était placée avant `/tickets/create`. Laravel interprétait donc `create` comme la valeur du paramètre `{ticket}`. Comme aucun ticket avec cet identifiant n'existait, Laravel renvoyait une erreur 404. Il fallait placer la route `/tickets/create` avant la route `/tickets/{ticket}`.
Q2: `@csrf` protège contre les attaques CSRF (Cross-Site Request Forgery), qui consistent à envoyer une requête non autorisée au nom d'un utilisateur. Sans ce jeton, Laravel renvoie une erreur "419 Page Expired".
Q3:La validation côté serveur est nécessaire car les données du formulaire peuvent être modifiées par l'utilisateur à l'aide des outils du navigateur ou d'une requête personnalisée. Le serveur doit donc vérifier que les données reçues sont valides et respectent les règles définies.