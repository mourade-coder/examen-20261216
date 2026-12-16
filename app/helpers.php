<?php

/** Échappe une valeur pour l'affichage HTML. */
function h($v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

/** Formate un montant en Ariary. */
function ar($v): string
{
    return number_format((float) $v, 0, ',', ' ') . ' Ar';
}

/** Retourne la date au format Y-m-d si elle est valide, sinon la date du jour. */
function dateOuAujourdhui($v): string
{
    $v = (string) $v;
    $d = DateTime::createFromFormat('Y-m-d', $v);

    if ($d && $d->format('Y-m-d') === $v) {
        return $v;
    }

    return date('Y-m-d');
}
