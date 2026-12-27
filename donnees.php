<?php
/*
 * Tout le contenu du portfolio est ici.
 * Pour ajouter une expérience ou un projet, copier un bloc [ ... ], le coller au même niveau et changer le texte.
 */

const EMAIL_CONTACT = 'mahamadane.mbacke@etu.uca.fr';
const LINKEDIN = 'https://www.linkedin.com/in/mahamadane-mbacke-a60105346';
const FICHIER_CV = 'CV_Mahamadane_Mbacke.pdf';

$menu = [
    'about' => 'À propos', 'formations' => 'Formations', 'experiences' => 'Expériences',
    'competences' => 'Compétences', 'projets' => 'Projets', 'divers' => 'Divers',
    'cv' => 'CV', 'contacts' => 'Contacts',
];

$formations = [
    [
        'titre' => 'BUT Réseaux et Télécommunications, parcours Cybersécurité',
        'date'  => 'En cours (3e année)',
        'lieu'  => "IUT Clermont Auvergne, site d'Aubière",
        'texte' => 'Administration des réseaux et des systèmes, cybersécurité, télécommunications, téléphonie et programmation.',
    ],
    [
        'titre' => 'Baccalauréat en sciences expérimentales',
        'date'  => '2024',
        'lieu'  => 'École privée Fallou Galass, Diourbel, Sénégal, mention Bien',
        'texte' => 'Sciences de la vie et de la Terre (SVT), physique, chimie et mathématiques.',
    ],
];

$experiences = [
    [
        'titre' => 'Enquêteur sur le réseau T2C, campagne 2026',
        'date'  => '11/2026 – 12/2026',
        'lieu'  => "Institut TEST, pour le SMTC de l'agglomération clermontoise, Clermont-Ferrand",
        'texte' => "Enquête Origine-Destination, destinée à mieux connaître les déplacements des voyageurs et à préparer l'évolution de l'offre de transport.",
        'points' => [
            'Interroger les voyageurs en face à face, à bord des véhicules du réseau',
            'Saisir sur tablette le trajet, les correspondances, le motif et le titre de transport',
            'Compter les voyageurs',
            'Suivre un planning en autonomie et recueillir des données fiables',
        ],
    ],
    [
        'titre' => "Agent d'accueil",
        'date'  => '07/2026 – 08/2026',
        'lieu'  => 'Dax',
        'points' => ['Accueillir, informer et orienter le public', 'Gérer les demandes en autonomie'],
    ],
    [
        'titre' => 'Stage en réseaux et télécommunications',
        'date'  => '04/2026 – 06/2026',
        'lieu'  => "Art Vidéo, Cournon-d'Auvergne",
        'points' => [
            'Wi-Fi : participer à la rénovation du réseau de résidences du Crous de Clermont-Ferrand, en cartographiant le signal en 2,4 et 5 GHz (NetSpot, WiFi Heatmap) et en mesurant les débits TCP et UDP (iPerf)',
            'IPTV : participer au déploiement de la télévision sur IP dans un hôtel, de la réception TNT et satellite à la diffusion en multicast',
            'Internet par satellite : participer à des installations chez les clients',
        ],
    ],
    [
        'titre' => 'Aide à domicile',
        'date'  => '01/2025 – 06/2025',
        'lieu'  => 'Clermont-Ferrand',
        'texte' => 'Accompagnement quotidien et entretien du logement, avec patience, fiabilité et autonomie.',
    ],
    [
        'titre' => 'Cours de langues',
        'date'  => '02/2022 – 08/2024',
        'lieu'  => 'Institut privé de gestion, Dakar, Sénégal',
        'texte' => 'Soutien personnalisé aux élèves en difficulté.',
    ],
    [
        'titre' => 'Bénévolat',
        'date'  => '04/2023 – 04/2024',
        'lieu'  => 'Association des jeunes de Touba, Touba, Sénégal',
        'texte' => "Participation à des projets d'équipe, dont la distribution de denrées alimentaires aux personnes dans le besoin.",
    ],
];

$cyber = [
    'Analyse de risques'       => ['EBIOS', 'Agile Risk Manager', 'MITRE ATT&CK', 'Scénarios opérationnels'],
    'Protection du réseau'     => ['Stormshield', 'Filtrage', 'NAT', 'DMZ', 'Proxy', 'Certificats TLS'],
    'Supervision et détection' => ['Splunk', 'Syslog', 'Sysmon', 'Notions de Suricata', 'Notions de Wazuh'],
    "Tests d'intrusion"        => ['Kali Linux', 'Reconnaissance', 'Scan', 'Analyse de vulnérabilités', 'Exploitation en laboratoire'],
];

$competences = [
    'Techniques' => [
        'Réseaux' => 'Routeurs, switchs, VLAN, QoS, MPLS, DHCP, DNS, RADIUS, HTTPS',
        'Systèmes et virtualisation' => 'Linux Debian, Windows, Zabbix, VMware, VirtualBox, Docker',
        'Télécommunications' => 'Wi-Fi, LoRaWAN, IPTV, réception TNT et satellite, téléphonie',
        'Programmation' => 'Python, PowerShell, Arduino, HTML/CSS',
    ],
    'Linguistiques' => [
        'Wolof' => 'Langue maternelle', 'Français' => 'Bilingue (C2)',
        'Anglais' => 'Intermédiaire supérieur (B2)', 'Arabe' => 'Intermédiaire (B1)', 'Espagnol' => '',
    ],
    'Humaines' => [
        "Capacité d'adaptation" => "À l'aise avec de nouveaux outils et de nouveaux environnements",
        'Curiosité' => 'Veille et apprentissage réguliers',
        "Sens de l'écoute" => 'Développé au contact des clients, du public et des voyageurs',
        'Esprit critique' => 'Analyse et résolution de problèmes',
    ],
];

$categories = ['cyber' => 'Cybersécurité', 'reseaux' => 'Réseaux et télécoms', 'code' => 'Programmation'];

$projets = [
    [
        'id' => 'sae503', 'nom' => 'SAE 5.03', 'categories' => ['cyber', 'reseaux'],
        'titre' => "Sécurisation et supervision d'un système d'information",
        'image' => 'schema-sae503.svg', 'alt' => 'Schéma : une machine Kali attaque à travers un pare-feu Stormshield qui sépare une DMZ et un réseau interne, chacun surveillé par Splunk',
        'resume' => "Un scénario d'attaque complet et la maquette pour apprendre à le détecter et à le bloquer.",
        'outils' => ['EBIOS', 'MITRE ATT&CK', 'Stormshield', 'Splunk', 'Wazuh', 'Kali'],
        'details' => [
            'Contexte' => "Étudier comment un attaquant peut compromettre un système d'information, puis comment le détecter et le bloquer.",
            'Objectif' => "Comparer une version vulnérable et une version sécurisée de la même infrastructure, pour prouver l'efficacité de chaque mesure.",
            'Mission'  => "À partir d'une analyse de risques EBIOS, j'ai conçu un scénario d'attaque fondé sur MITRE ATT&CK, du repérage au rançongiciel, ainsi que la maquette pour le rejouer. J'ai associé une alerte à chaque étape avec Splunk, Suricata et Wazuh.",
            'Résultat' => "Le scénario, l'architecture et le plan de détection sont définis. Prochaine étape : rejouer l'attaque sur les deux versions, avant et après VPN, correctifs, cloisonnement et sauvegardes.",
        ],
    ],
    [
        'id' => 'sae501', 'nom' => 'SAE 5.01', 'categories' => ['reseaux', 'code'],
        'titre' => "Supervision thermique d'un PC par LoRaWAN",
        'image' => 'lorawan.jpg', 'alt' => 'Capteur du projet : carte Arduino UNO et module LoRa Dragino LA66',
        'resume' => "Un capteur alerte Zabbix par radio, qui met le PC en veille en cas de surchauffe.",
        'outils' => ['LoRaWAN', 'Arduino', 'Zabbix', 'Python', 'PowerShell', 'MQTT'],
        'details' => [
            'Contexte' => 'Introduire LoRaWAN dans la formation, avec une mise en œuvre complète et une étude du protocole.',
            'Objectif' => "Surveiller la température d'un PC à distance et le protéger automatiquement en cas de surchauffe.",
            'Mission'  => "J'ai relié un capteur Arduino à une passerelle Dragino, à The Things Network et à un serveur Zabbix sous Debian. J'ai développé les scripts en Python et PowerShell, et sécurisé la chaîne : chiffrement AES-128 et TLS, comptes dédiés, moindre privilège.",
            'Résultat' => 'La chaîne fonctionne de bout en bout : une mesure toutes les 3 minutes, une alerte en cas de surchauffe, puis la mise en veille prolongée et le réveil automatique du PC.',
        ],
    ],
    [
        'id' => 'iptv', 'nom' => 'Stage', 'categories' => ['reseaux'],
        'titre' => 'Déploiement IPTV dans un hôtel',
        'image' => 'iptv.jpg', 'alt' => "Mesureur de champ PROMAX affichant le spectre d'un signal TNT",
        'resume' => 'Des chaînes TNT et satellite distribuées dans les chambres par le réseau Ethernet.',
        'outils' => ['IPTV', 'Multicast', 'TNT', 'Satellite', 'PROMAX'],
        'details' => [
            'Contexte' => 'Un hôtel souhaitait proposer à une clientèle internationale les chaînes de la TNT et du satellite dans toutes ses chambres.',
            'Objectif' => 'Recevoir ces chaînes et les distribuer sur le réseau Ethernet déjà en place.',
            'Mission'  => "J'ai participé à l'installation de l'antenne et des paraboles, au contrôle du signal avec un mesureur de champ PROMAX, à la configuration des flux multicast avec un technicien spécialisé, puis aux tests dans les chambres.",
            'Résultat' => 'Le système a été mis en service et diffuse les chaînes demandées par le client.',
        ],
    ],
    [
        'id' => 'sae102', 'nom' => 'SAE 1.02', 'categories' => ['reseaux'], 'titre' => 'Réseau informatique',
        'resume' => "Les bases d'un réseau d'entreprise, avec le parcours Cisco CCNA.", 'outils' => ['Cisco', 'Routage', 'Wi-Fi'],
        'details' => [
            'Contexte' => 'Comprendre les briques du réseau : équipements, terminaux et protocoles (IP, DHCP, DNS, mail, web).',
            'Objectif' => "Installer un réseau : switchs, routeur d'accès Internet, point d'accès Wi-Fi, segmentation, adressage, routage et postes clients.",
            'Mission'  => "Étudier les modules du parcours Cisco CCNA et passer les tests associés, jusqu'à l'examen final contrôlé en classe.",
        ],
    ],
    [
        'id' => 'sae104', 'nom' => 'SAE 1.04', 'categories' => ['code'], 'titre' => 'Portfolio',
        'resume' => 'Ce site, commencé en première année et enrichi depuis.', 'outils' => ['HTML', 'CSS', 'JavaScript', 'PHP'],
        'details' => [
            'Contexte' => 'Développer mes premières pages personnelles.',
            'Objectif' => 'Créer un site web pour construire mon identité numérique professionnelle.',
            'Mission'  => 'Présenter mon parcours, mes compétences et mes projets.',
            'Résultat' => 'Le site que vous consultez en ce moment.',
        ],
    ],
    [
        'id' => 'sae105', 'nom' => 'SAE 1.05', 'categories' => ['code'], 'titre' => 'Traitement de données',
        'resume' => "Un script qui calcule les heures de cours à partir de l'emploi du temps.", 'outils' => ['Python'],
        'details' => [
            'Contexte' => "Traiter les données du système d'information pour répondre à un besoin interne.",
            'Objectif' => "Afficher les modules d'un enseignant, ses heures de CM, TD et TP, et leur total en équivalent TD.",
            'Mission'  => "Extraire les données de l'emploi du temps et écrire un script Python qui s'adapte au nom saisi.",
        ],
    ],
];

// Étapes du scénario de la SAE 5.03, affichées sous forme interactive
$attaque = [
    ['Repérage', "L'attaquant scanne l'adresse publique pour trouver un service exposé.", "Le pare-feu et l'IDS signalent le scan réseau.", "Remplacer l'accès exposé par un VPN."],
    ['Accès initial', 'Il exploite une vulnérabilité du serveur exposé dans la DMZ.', 'Splunk remonte une alerte : service exposé compromis.', 'Appliquer les correctifs et fermer la redirection de port.'],
    ['Persistance', 'Il crée un compte caché et efface des journaux pour rester discret.', 'Wazuh repère le compte non autorisé et les journaux modifiés.', 'Centraliser les journaux hors de la machine attaquée.'],
    ['Escalade', "Il explore le réseau interne et vise le contrôleur de domaine Active Directory.", 'Les journaux Active Directory révèlent une activité anormale.', 'Corriger la vulnérabilité du contrôleur de domaine.'],
    ['Mouvement latéral', 'Il passe du serveur aux postes des utilisateurs.', 'Une alerte signale le passage vers les postes.', 'Cloisonner les réseaux et filtrer les flux entre eux.'],
    ['Impact', 'Il supprime les sauvegardes puis chiffre les données : rançongiciel.', 'Alerte critique : chiffrement massif et exfiltration.', 'Garder des sauvegardes hors ligne.'],
];
