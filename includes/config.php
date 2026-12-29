<?php
// Tes liens : remplis entre les guillemets. Un champ vide n'est pas affiché.
$email    = 'siham.rahmouni.dev@gmail.com';
$linkedin = 'https://www.linkedin.com/in/siham-rahmouni-a7b414342/'; 
$github   = 'https://github.com/sihamrahmounidev-maker';

// Projets : ajoute un bloc pour ajouter un projet.
$projets = [
    [
        'titre' => 'TrackMood Pro',
        'type'  => "Application web (en cours)",
        'image' => 'images/trackmood.png',
        'texte' => "Une application pour suivre son humeur, ses habitudes et sa productivité au quotidien. On y suit ses objectifs et on analyse son évolution avec des statistiques interactives.",
        'techs' => ['HTML', 'CSS', 'JavaScript', 'PHP', 'MySQL', 'Chart.js'],
        'code'  => '',   // lien GitHub du projet
        'demo'  => '',   // lien du site en ligne
    ],
    [
        'titre' => 'CausiVue',
        'type'  => "Projet de fin d'études (en cours)",
        'image' => 'images/causivue.png',
        'texte' => "Une application de gestion et de suivi de projets : on y gère les tâches et on identifie les problèmes, leurs causes et leurs impacts.",
        'techs' => ['HTML', 'CSS', 'PHP', 'MySQL'],
        'code'  => '',
        'demo'  => '',
    ],
];

// Échappe le texte avant de l'afficher en HTML.
function e(string $valeur): string
{
    return htmlspecialchars($valeur, ENT_QUOTES, 'UTF-8');
}