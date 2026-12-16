EX1:
Laravel affiche « The selected status is invalid. » car la valeur sleeping ne fait pas partie des statuts autorisés par la règle Rule::in().
EX2:
Le scope produit la requête SQL suivante :
= "select * from \"tickets\" where \"status\" = ? order by \"id\" asc"
Cette requête sélectionne les tickets dont le statut est `waiting` et les trie par `id` dans l'ordre croissant (`asc`). Le `?` représente une valeur liée (`waiting`).
EX3:
Il y a 3 personnes devant moi dans la file d'attente. J'ai vérifié ce nombre en comptant les tickets dans la section Waiting.
EX4:
Les badges affichent un objet JSON contenant les informations du sujet (id, name, created_at, updated_at), car la relation topic est affichée directement au lieu d'afficher uniquement son nom.
EX5:
Le message affiché est « The selected topic id is invalid. ». La règle `exists:topics,id` vérifie que le topic_id existe dans la table topics.
EX6:
Le sujet sélectionné contient 2 tickets.
EX7:
La liste contient 8 éléments. L'objet topic contient les champs id, name, created_at et updated_at. Une application mobile peut utiliser ces données.
EX8:
Non testée : aucun camarade disponible pour effectuer l'échange et le test du projet.
Question de fin de TP:
 1:Ticket::waiting() récupère les tickets dont le statut est waiting, triés par identifiant. Un scope permet de réutiliser cette requête sans répéter le même where dans plusieurs endroits.
 2:La table tickets contient la colonne topic_id, car chaque ticket appartient à un seul sujet, tandis qu'un sujet peut avoir plusieurs tickets.
 3:Une application mobile ou un autre programme informatique peut utiliser les données JSON pour récupérer la liste des tickets en attente.