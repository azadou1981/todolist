# Mémo Symfony

**Un pense-bête complet pour démarrer et travailler avec Symfony.**

## 1. Les packages de production (`require`)

Ces packages sont indispensables au fonctionnement de l'application sur le serveur.

| Commande                          | Alias     | Utilité |
|-----------------------------------|-----------|---------|
| `composer require orm`            | `orm`     | Doctrine ORM et la gestion de la base de données. |
| `composer require twig`           | `twig`    | Le moteur de rendu de templates. |
| `composer require form validator` | `form`    | Gestion des formulaires et validation des données. |
| `composer require security`       | `security`| Authentification et autorisations (Access Control). |
| `composer require asset`          | `asset`   | Gestion des ressources (CSS, JS, Images). |

## 2. Les packages de développement (`require --dev`)

Ces outils ne sont utilisés que par le développeur et ne seront pas installés en production.

| Commande                                | Alias      | Utilité |
|-----------------------------------------|------------|---------|
| `composer require --dev maker`          | `maker`    | Générateur de code (contrôleurs, entités, migrations). |
| `composer require --dev profiler`       | `profiler` | La barre de debug en bas de l'écran (indispensable !). |
| `composer require --dev orm-fixtures`   | `fixtures` | Pour générer tes données de test (ton Admin, tes produits). |
| `composer require --dev debug`          | `debug`    | Ajoute la fonction `dd()` (Dump and Die) pour inspecter les variables. |

## 3. Recommandation : La commande "Combo"

Au lieu de tout taper un par un, lance ces deux lignes dans ton terminal :

```bash
# Base solide (production)
composer require orm twig

# Outils de travail (développement)
composer require --dev maker orm-fixtures
