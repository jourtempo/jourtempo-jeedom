# Changelog

## 1.1

- **Correction** : « Tempo aujourd'hui » et « Tempo demain » suivent le jour de la facture, de 6 h à 6 h. De minuit à 6 h, les commandes donnaient la couleur du jour suivant.
- **Correction** : « EJP aujourd'hui » change à 1 h du matin, à la fin de la pointe, et non à minuit.
- Si un scénario compensait le changement de minuit, vous pouvez retirer cette compensation.

## 1.0

- Première version : couleur Tempo et jour EJP d'aujourd'hui et de demain, jours restants, part historique de jours rouges à J+2 et J+3.
- Donnée périmée (date `perime_apres` dépassée) : couleurs et jours EJP à `inconnu`, commandes binaires à 0 ; dernière réponse gardée en cas de panne de l'API.
