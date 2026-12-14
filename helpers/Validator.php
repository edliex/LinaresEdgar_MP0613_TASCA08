<?php
namespace App\Helpers;
/**
 * Classe Validator amb la lògica de validació de formularis i paràmetres de ruta.
 */
class Validator
{
    /**
     * Valida el nom d'una tasca: obligatori i màxim 255 caràcters.
     * Retorna null si és vàlid, o el missatge d'error si falla.
     */
    public static function validateNom(string $nom): ?string
    {
        $nom = trim($nom);

        if ($nom === '') {
            return 'El nom de la tasca és obligatori.';
        }

        if (mb_strlen($nom) > 255) {
            return 'El nom de la tasca no pot superar els 255 caràcters.';
        }

        return null;
    }

    /**
     * Comprova si un ID rebut per ruta és un enter positiu (> 0).
     */
    public static function isValidId(string $id): bool
    {
        return filter_var($id, FILTER_VALIDATE_INT) !== false && (int) $id > 0;
    }
}