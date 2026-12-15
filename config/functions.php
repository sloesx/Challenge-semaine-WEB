<?php
function h($valeur)
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}
function liste_pays()
{
    return ['France', 'Belgique', 'Luxembourg', 'Suisse', 'Allemagne', 'Espagne', 'Italie', 'Canada', 'Autre'];
}
