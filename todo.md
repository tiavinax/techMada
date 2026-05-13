# PROJET CONGÉS CI4 - CHECKLIST

## 1. BASE DE DONNÉES (20 min)
- [ok] Créer la base de données SQLite/MySQL
- [ok] Migration `departements`
- [ok] Migration `types_conge`
- [ok] Migration `employes`
- [ok] Migration `soldes`
- [ok] Migration `demandes_conge`
- [ok] Seeder : 1 admin (role=admin)
- [ok] Seeder : 2 employés (role=employe)
- [ok] Seeder : 1 RH (role=rh)
- [ok] Seeder : 3 types de congés (CP, RTT, Sans solde)
- [ok] Seeder : soldes initialisés pour chaque employé (année en cours)

## 2. AUTHENTIFICATION & RÔLES (40 min)
- [ok] Configurer session CI4
- [ok] Activer CSRF globalement
- [ok] Créer AuthFilter (vérifie connexion + rôle)
- [ok] Routes protégées par groupe : `/employe`, `/rh`, `/admin`
- [ok] Contrôleur Login : formulaire, `password_hash()` vérification
- [ok] Contrôleur Logout : destruction session
- [ok] Layout partagé `app.php` avec sidebar dynamique selon rôle

## 3. ESPACE EMPLOYÉ (60 min)
- [ok] Tableau de bord employé (solde, demandes récentes)
- [ok] Formulaire soumission demande (type, dates, motif)
- [ok] Calcul `nb_jours` (dates → différence jours calendaires simplifié)
- [ok] Vérification chevauchement avec demandes existantes (statut en_attente ou approuvee)
- [ok] Vérification solde suffisant avant soumission (alerte flash)
- [ok] Lister ses demandes avec statut
- [ok] Voir solde restant par type (jours_attribues - jours_pris)
- [ok] Annuler demande (si statut = en_attente)
- [ok] Modifier profil (nom, mot_de_passe)

## 4. ESPACE RH (50 min)
- [ok] Lister toutes demandes en attente
- [ok] Filtres : par département, par statut
- [ok] Bouton Approuver :
  - Vérifier solde suffisant (jours_attribues - jours_pris >= nb_jours demandé)
  - UPDATE `soldes` SET jours_pris = jours_pris + nb_jours
  - UPDATE `demandes_conge` SET statut = 'approuvee', traite_par = session(id), date_traitement = NOW()
- [ok] Bouton Refuser :
  - UPDATE `demandes_conge` SET statut = 'refusee', commentaire_rh, traite_par = session(id), date_traitement = NOW()
  - Pas de modification solde
- [ok] Voir solde de chaque employé (consultation)

## 5. ESPACE ADMIN (30 min)
- [ok] CRUD employés (créer, modifier, désactiver/actif)
- [ok] CRUD départements
- [ok] CRUD types de congé
- [ok] Tableau de bord : absences du mois en cours (toutes demandes approuvées du mois)
- [ok] Initialiser / ajuster solde annuel d'un employé (modifier `soldes.jours_attribues`)
- [ok] Voir historique complet de toutes demandes (tous statuts)

## 6. LOGIQUE MÉTIER SPÉCIALE (vérifier partout)
- [ok] Solde déduit UNIQUEMENT à l'approbation
- [ok] Annulation après approbation → recréditer solde (jours_pris - nb_jours)
- [ok] Refus après approbation impossible (statut ne peut pas revenir en arrière)
- [ok] Empêcher chevauchement (mêmes dates, même employé, statut en_attente ou approuvee)
- [ok] Empêcher date_debut = date_fin
- [ok] Message flash explicite pour solde insuffisant

## 7. FINITIONS (20 min)
- [ok] Flashdata sur toutes les actions (succès/erreur)
- [ok] Pattern PRG (POST → redirect)
- [ok] Aucun JS métier (tout PHP)
- [ok] Validation CI4 dans les modèles
- [ok] README : installation, migration, seeder, test