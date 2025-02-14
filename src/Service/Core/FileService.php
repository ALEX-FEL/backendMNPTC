<?php

namespace App\Service\Core;

use Symfony\Component\HttpFoundation\File\UploadedFile;

/**
 * Service FileService
 *
 * Service utilitaire pour la gestion des fichiers. Cette classe fournit des fonctionnalités
 * telles que l'upload, la suppression, ou la modification des fichiers.
 */
class FileService
{
    /**
     * Gère le téléchargement d'un fichier vers un répertoire spécifié.
     *
     * @param string $uploadDir     Le chemin du répertoire de destination.
     * @param UploadedFile $file    Le fichier à télécharger.
     *
     * @return string|null Le nom du fichier téléchargé ou null si le téléchargement échoue.
     */
    public function uploadFile(string $uploadDir, UploadedFile $file): ?string
    {
        // Vérifie si un fichier a été fourni et s'il est valide
        if ($file && $file->isValid()) {
            // Génère un nom unique pour le fichier en utilisant une clé unique suivie de son extension
            $fileName = uniqid() . '.' . $file->guessExtension();
            // Déplace le fichier vers le répertoire cible
            $file->move($uploadDir, $fileName);
            // Retourne le nom du fichier téléchargé
            return $fileName;
        }
        // Retourne null si le fichier est invalide ou non fourni
        return null;
    }

    /**
     * Supprime un fichier donné.
     *
     * @param string $filePath Le chemin complet du fichier à supprimer.
     *
     * @return bool Retourne `true` si la suppression réussit, sinon `false`.
     */
    public function removeFile(string $filePath): bool
    {
        // Vérifie si le fichier existe à l'emplacement spécifié
        if (file_exists($filePath)) {
            // Tente de supprimer le fichier et retourne `true` si la suppression réussit
            return unlink($filePath);
        }
        // Retourne `false` si le fichier n'existe pas ou si la suppression échoue
        return false;
    }

    // /**
    //  * Met à jour un fichier existant avec un nouveau fichier.
    //  *
    //  * @param string       $uploadDir   Le chemin du répertoire de destination.
    //  * @param UploadedFile $newFile     Le nouveau fichier à télécharger.
    //  * @param string|null  $oldFilePath Le chemin de l'ancien fichier (peut être null).
    //  *
    //  * @return string|null Le nom du nouveau fichier téléchargé ou null en cas d'échec.
    //  */
    // public function updateFile(string $uploadDir, UploadedFile $newFile, ?string $oldFilePath = null): ?string
    // {
    //     // Supprime l'ancien fichier si un chemin valide est fourni
    //     if ($oldFilePath && file_exists($oldFilePath)) {
    //         unlink($oldFilePath); // La fonction `unlink` supprime le fichier du système de fichiers
    //     }
    //     // Vérifie que le nouveau fichier est valide avant de procéder au téléchargement
    //     if ($newFile && $newFile->isValid()) {
    //         // Génère un nom unique pour le nouveau fichier en ajoutant une extension appropriée
    //         $fileName = uniqid() . '.' . $newFile->guessExtension();
    //         // Déplace le fichier téléchargé dans le répertoire de destination spécifié
    //         $newFile->move($uploadDir, $fileName);
    //         // Retourne le nom du fichier téléchargé
    //         return $fileName;
    //     }
    //     // Retourne null en cas d'échec du téléchargement ou si le fichier est invalide
    //     return null;
    // }
}
