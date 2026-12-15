EX1:
Laravel affiche « The selected status is invalid. » car la valeur sleeping ne fait pas partie des statuts autorisés par la règle Rule::in().
EX2:
Le scope produit la requête SQL suivante :
= "select * from \"tickets\" where \"status\" = ? order by \"id\" asc"
Cette requête sélectionne les tickets dont le statut est `waiting` et les trie par `id` dans l'ordre croissant (`asc`). Le `?` représente une valeur liée (`waiting`).
EX3:
