# TP2 - Laravel
EX1: 
Question 1
Les noms des tickets sont différents, car la Factory utilise Faker pour générer des données aléatoires. À chaque exécution, de nouveaux noms et descriptions sont créés.
EX2:
La page affiche une erreur 404 Not Found, car le ticket 999 n'existe pas dans la base de données.
EX3 :
La page affiche une erreur 404 Not Found. La route `/tickets/{ticket}` est examinée avant la route `/tickets/create`. Le mot « create » est interprété comme un identifiant de ticket. Comme ce ticket n’existe pas dans la base de données, Laravel retourne une erreur 404.
EX4 :
Après avoir supprimé temporairement la directive `@csrf` du formulaire, j'ai soumis ce dernier. Cependant, aucun message d'erreur ne s'est affiché et le ticket a été ajouté à la file d'attente.
