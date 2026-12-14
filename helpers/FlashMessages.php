<?php
namespace App\Helpers;
/**
 * Classe FlashMessages per gestionar notificacions temporals a la sessió.
 */
class FlashMessages
{
    /**
     * Desa un missatge flash a la sessió.
     */
    public static function set(string $type, string $message): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION['flash_messages'][] = [
            'type'    => $type,
            'message' => $message,
        ];
    }

    /**
     * Retorna tots els missatges pendents i els esborra de la sessió.
     */
    public static function getAll(): array
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $messages = $_SESSION['flash_messages'] ?? [];
        unset($_SESSION['flash_messages']);

        return $messages;
    }

    /**
     * Mostra els missatges flash en format d'alertes de Bootstrap 5.
     */
    public static function display(): void
    {
        $messages = self::getAll();

        foreach ($messages as $flash) {
            // Convertim 'error' a 'danger' per a Bootstrap
            $bootstrapClass = match ($flash['type']) {
                'success' => 'alert-success',
                'error'   => 'alert-danger',
                'warning' => 'alert-warning',
                default   => 'alert-info',
            };

            $text = htmlspecialchars($flash['message']);

            echo "<div class=\"alert {$bootstrapClass} alert-dismissible fade show\" role=\"alert\">";
            echo $text;
            echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tancar"></button>';
            echo '</div>';
        }
    }
}