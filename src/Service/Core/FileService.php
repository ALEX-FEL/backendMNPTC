<?php

namespace App\Service\Core;

use Symfony\Component\HttpFoundation\File\UploadedFile;

class FileService
{
    public function uploadFile(string $uploadDir, UploadedFile $file): ?string
    {
        if ($file && $file->isValid()) {
            $fileName = uniqid() . '.' . $file->guessExtension();
            $file->move($uploadDir, $fileName);
            return $fileName;
        }
        return null;
    }

    public function removeFile(string $filePath): bool
    {
        // Vérifiez si le fichier existe
        if (file_exists($filePath)) {
            // Supprimez le fichier et renvoyez vrai si la suppression a réussi
            return unlink($filePath);
        }
        // Retourne faux si le fichier n'existe pas ou si la suppression a échoué
        return false;
    }

    public function updateAvatar(object $entity, UploadedFile $file, string $uploadDir): void
    {
        // Supprimer l'ancien fichier si un chemin existe dans l'entité
        $currentAvatar = $entity->getAvatar();
        if ($currentAvatar) {
            $this->removeFile($uploadDir . '/' . $currentAvatar);
        }
        // Télécharger le nouveau fichier
        $newFileName = $this->uploadFile($uploadDir, $file);
        $entity->setAvatar($newFileName);
    }
}
