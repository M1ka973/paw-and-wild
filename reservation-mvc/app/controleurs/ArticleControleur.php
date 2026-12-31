<?php
class ArticleControleur
{
    // Photos de chaque article : la grande, puis celles des trois étapes.
    // Les textes sont dans app/langues/, avec des clés comme article_jeux_titre.
    private $articles = [
        'vacances' => ['experience-pet-friendly', 'cottage-nature', 'bien-etre-canin', 'hero-pet-friendly'],
        'randonnees' => ['randonnee-canine', 'chalet-forest', 'randonnee-canine', 'bien-etre-canin'],
        'jeux' => ['activites-canines', 'hero-pet-friendly', 'experience-pet-friendly', 'bien-etre-canin'],
    ];

    public function lire()
    {
        $id = $_GET['id'] ?? '';

        // Article inconnu : retour à l'accueil
        if (!is_string($id) || !isset($this->articles[$id])) {
            header('Location: ./');
            exit;
        }

        $photos = $this->articles[$id];
        $cle = 'article_' . $id . '_';
        $autres = array_diff(array_keys($this->articles), [$id]);
        $titre = t($cle . 'titre') . ' — Paw & Wild';

        require 'app/vues/commun/entete.php';
        require 'app/vues/article/lire.php';
        require 'app/vues/commun/pied.php';
    }
}
