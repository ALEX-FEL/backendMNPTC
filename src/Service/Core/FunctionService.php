<?php

namespace App\Service\Core;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

/**
 * Service FunctionService
 * 
 * Service utilitaire fournissant diverses fonctions génériques.
 *
 * Cette classe contient des méthodes utiles pouvant être utilisées dans
 * différentes parties de l'application, comme la génération de mots de passe,
 * le filtrage de données, ou d'autres traitements communs.
 */
class FunctionService
{
    /**
     * Génère un mot de passe aléatoire de la longueur spécifiée.
     *
     * @param int $length La longueur du mot de passe (par défaut 10 caractères).
     *
     * @return string Le mot de passe généré.
     */
    public function generatePassword(int $length = 10): string
    {
        // Ensemble des caractères possibles pour le mot de passe
        $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%&*-_';
        // Initialisation de la chaîne qui contiendra le mot de passe généré
        $password = '';
        // Calcul de l'index maximal dans la chaîne de caractères
        $maxIndex = strlen($characters) - 1;
        // Génération du mot de passe caractère par caractère
        for ($i = 0; $i < $length; $i++) {
            // Sélection d'un caractère aléatoire parmi ceux disponibles
            $password .= $characters[random_int(0, $maxIndex)];
        }
        // Retourne le mot de passe généré
        return $password;
    }

    /**
     * Filtre les champs autorisés dans les données.
     *
     * @param array $data          Les données à filtrer.
     * @param array $allowedFields Les champs autorisés.
     *
     * @return array Les données filtrées.
     */
    public function alloweFields(array $data, array $allowedFields): array
    {
        // Filtre les données pour ne conserver que les champs figurant dans $allowedFields
        return array_filter($data, function ($key) use ($allowedFields) {
            return in_array($key, $allowedFields, true); // Vérifie si la clé est dans les champs autorisés
        }, ARRAY_FILTER_USE_KEY); // Applique le filtre uniquement sur les clés (et non sur les valeurs)

        if (empty($data)) {
            throw new BadRequestHttpException();
        }
    }

    /**
     * Exclut les champs non modifiables des données.
     *
     * @param array $data           Les données à filtrer.
     * @param array $excludedFields Les champs à exclure.
     *
     * * @throws BadRequestHttpException Si aucun champ reste.
     * 
     * @return array Les données filtrées sans les champs exclus.
     */
    public function excludeFields(array $data, array $excludedFields): array
    {
        // Parcourt les champs à exclure
        foreach ($excludedFields as $field) {
            // Vérifie si le champ existe dans les données, puis le supprime
            if (array_key_exists($field, $data)) {
                unset($data[$field]);
            }
        }

        if (empty($data)) {
            throw new BadRequestHttpException();
        }
        
        // Retourne les données après exclusion
        return $data;
    }
}
