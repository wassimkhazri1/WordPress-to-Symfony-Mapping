# WordPress-to-Symfony-Mapping

Comparaison technique entre WordPress (CMS) et Symfony (Framework) pour illustrer la transposition de concepts.

# 🔄 WordPress → Symfony : Mapping de Concepts

Ce projet montre comment transposer des fonctionnalités WordPress vers Symfony.

## 🛠️ Exemples Comparés

| Fonctionnalité      | WordPress                      | Symfony                             |
| ------------------- | ------------------------------ | ----------------------------------- |
| Custom Post Types   | `register_post_type()`         | Doctrine Entities (`#[ORM\Entity]`) |
| Custom Fields (ACF) | Fichier JSON ACF               | Entités + Formulaires               |
| Hooks               | `add_action('save_post', ...)` | Event Subscribers                   |

## 📁 Structure

📁 wordpress-examples/
├── custom-post-types.php
├── acf-fields.json
└── hooks.php
📁 symfony-equivalents/
├── Entity/
│ └── Product.php
├── EventSubscriber/
│ └── ProductSubscriber.php
└── config/
└── product.yaml

## 🚀 Pourquoi Ce Projet ?

- **Compréhension** : Montre comment résoudre les mêmes besoins dans 2 écosystèmes.
- **Transition** : Aide les devs WordPress à passer à Symfony.
- **Optimisation** : Préparation pour des projets comme des migrations de CMS.
