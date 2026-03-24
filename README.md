# 🚗 RestiLoc - Prototype API Sécurisée

## 📝 Présentation du projet
Ce projet a été réalisé dans le cadre du **BTS SIO** (Services Informatiques aux Organisations). 
**RestiLoc** est une application de gestion de restitution de véhicules de location. Ce dépôt contient la partie **Back-end** (API REST) permettant aux experts de consulter leurs missions quotidiennes.

L'objectif principal de ce prototype est de démontrer la mise en œuvre de **bonnes pratiques de sécurité** et de **traçabilité** (RGPD).

## 🛠 Technologies utilisées
* **Serveur Local :** Laragon (Apache)
* **Langage :** PHP 8.2+
* **Base de données :** MySQL / MariaDB
* **IDE :** PhpStorm
* **Gestion de version :** Git / GitHub

## 🔐 Sécurité & Conformité (Points clés)
Le prototype intègre les correctifs de sécurité suivants :
1. **Protection contre les Injections SQL :** Utilisation systématique de requêtes préparées avec l'extension **PDO** et filtrage des entrées via `FILTER_VALIDATE_INT`.
2. **Traçabilité (RGPD) :** Mise en place d'un **Trigger MySQL** (`trig_audit_delete_mission`) qui enregistre automatiquement chaque suppression de mission dans une table d'audit.
3. **Analyse de vulnérabilité :** Identification d'une faille de type **IDOR** au niveau de l'URL pour sensibiliser aux risques de l'accès direct aux ressources.

## 📂 Structure du projet
```text
restiloc/
├── api/
│   ├── config.php                      # Connexion sécurisée à la BDD (PDO)
│   └── getLesMissionsByIdExpert.php    # Service Web retournant le JSON
├── sql/
│   └── restiloc_db.sql                 # Schéma de la base et jeu d'essai
└── README.md                           # Documentation du projet
