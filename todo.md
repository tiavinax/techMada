# PROJET CONGÉS CI4 - CHECKLIST

## 1. BASE DE DONNÉES (20 min)
- [ ] Créer la base de données SQLite/MySQL
- [ ] Migration `departements`
- [ ] Migration `types_conge`
- [ ] Migration `employes`
- [ ] Migration `soldes`
- [ ] Migration `demandes_conge`
- [ ] Seeder : 1 admin (role=admin)
- [ ] Seeder : 2 employés (role=employe)
- [ ] Seeder : 1 RH (role=rh)
- [ ] Seeder : 3 types de congés (CP, RTT, Sans solde)
- [ ] Seeder : soldes initialisés pour chaque employé (année en cours)

## 2. AUTHENTIFICATION & RÔLES (40 min)
- [ ] Configurer session CI4
- [ ] Activer CSRF globalement
- [ ] Créer AuthFilter (vérifie connexion + rôle)
- [ ] Routes protégées par groupe : `/employe`, `/rh`, `/admin`
- [ ] Contrôleur Login : formulaire, `password_hash()` vérification
- [ ] Contrôleur Logout : destruction session
- [ ] Layout partagé `app.php` avec sidebar dynamique selon rôle

## 3. ESPACE EMPLOYÉ (60 min)
- [ ] Tableau de bord employé (solde, demandes récentes)
- [ ] Formulaire soumission demande (type, dates, motif)
- [ ] Calcul `nb_jours` (dates → différence jours calendaires simplifié)
- [ ] Vérification chevauchement avec demandes existantes (statut en_attente ou approuvee)
- [ ] Vérification solde suffisant avant soumission (alerte flash)
- [ ] Lister ses demandes avec statut
- [ ] Voir solde restant par type (jours_attribues - jours_pris)
- [ ] Annuler demande (si statut = en_attente)
- [ ] Modifier profil (nom, mot_de_passe)

## 4. ESPACE RH (50 min)
- [ ] Lister toutes demandes en attente
- [ ] Filtres : par département, par statut
- [ ] Bouton Approuver :
  - Vérifier solde suffisant (jours_attribues - jours_pris >= nb_jours demandé)
  - UPDATE `soldes` SET jours_pris = jours_pris + nb_jours
  - UPDATE `demandes_conge` SET statut = 'approuvee', traite_par = session(id), date_traitement = NOW()
- [ ] Bouton Refuser :
  - UPDATE `demandes_conge` SET statut = 'refusee', commentaire_rh, traite_par = session(id), date_traitement = NOW()
  - Pas de modification solde
- [ ] Voir solde de chaque employé (consultation)

## 5. ESPACE ADMIN (30 min)
- [ ] CRUD employés (créer, modifier, désactiver/actif)
- [ ] CRUD départements
- [ ] CRUD types de congé
- [ ] Tableau de bord : absences du mois en cours (toutes demandes approuvées du mois)
- [ ] Initialiser / ajuster solde annuel d'un employé (modifier `soldes.jours_attribues`)
- [ ] Voir historique complet de toutes demandes (tous statuts)

## 6. LOGIQUE MÉTIER SPÉCIALE (vérifier partout)
- [ ] Solde déduit UNIQUEMENT à l'approbation
- [ ] Annulation après approbation → recréditer solde (jours_pris - nb_jours)
- [ ] Refus après approbation impossible (statut ne peut pas revenir en arrière)
- [ ] Empêcher chevauchement (mêmes dates, même employé, statut en_attente ou approuvee)
- [ ] Empêcher date_debut = date_fin
- [ ] Message flash explicite pour solde insuffisant

## 7. FINITIONS (20 min)
- [ ] Flashdata sur toutes les actions (succès/erreur)
- [ ] Pattern PRG (POST → redirect)
- [ ] Aucun JS métier (tout PHP)
- [ ] Validation CI4 dans les modèles
- [ ] README : installation, migration, seeder, test