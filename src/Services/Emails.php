<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\View;

/**
 * Transactional email bodies (French). Each method returns [subject, htmlBody]
 * and can be passed to Mailer::send(). Values are escaped to avoid injection.
 */
final class Emails
{
    private static function wrap(string $title, string $inner): string
    {
        return '<div style="font-family:Arial,sans-serif;max-width:600px;margin:auto;color:#2b2b2b">'
            . '<h1 style="color:#6b3f2b">Vite &amp; Gourmand</h1>'
            . '<h2>' . View::e($title) . '</h2>'
            . $inner
            . '<hr><p style="font-size:12px;color:#888">Cet e-mail vous est envoyé par Vite &amp; Gourmand. '
            . 'Si vous n\'êtes pas à l\'origine de cette demande, ignorez ce message.</p></div>';
    }

    /** @return array{0:string,1:string} */
    public static function welcome(string $prenom): array
    {
        $body = self::wrap(
            'Bienvenue !',
            '<p>Bonjour ' . View::e($prenom) . ',</p>'
            . '<p>Votre compte a bien été créé. Vous pouvez dès à présent parcourir nos menus '
            . 'et passer commande pour vos événements.</p>'
            . '<p>À très bientôt,<br>L\'équipe Vite &amp; Gourmand.</p>'
        );
        return ['Bienvenue chez Vite & Gourmand', $body];
    }

    /** @return array{0:string,1:string} */
    public static function passwordReset(string $prenom, string $link): array
    {
        $body = self::wrap(
            'Réinitialisation de votre mot de passe',
            '<p>Bonjour ' . View::e($prenom) . ',</p>'
            . '<p>Vous avez demandé à réinitialiser votre mot de passe. '
            . 'Ce lien est valable une heure :</p>'
            . '<p><a href="' . View::e($link) . '" '
            . 'style="background:#e0a458;color:#fff;padding:10px 18px;text-decoration:none;border-radius:4px">'
            . 'Réinitialiser mon mot de passe</a></p>'
            . '<p>Ou copiez ce lien : ' . View::e($link) . '</p>'
        );
        return ['Réinitialisation de votre mot de passe', $body];
    }

    /** @return array{0:string,1:string} */
    public static function orderConfirmation(string $prenom, int $orderId, string $menu, float $total): array
    {
        $body = self::wrap(
            'Confirmation de votre commande n°' . $orderId,
            '<p>Bonjour ' . View::e($prenom) . ',</p>'
            . '<p>Nous avons bien reçu votre commande <strong>n°' . $orderId . '</strong> '
            . 'pour le menu « ' . View::e($menu) . ' ».</p>'
            . '<p>Montant total : <strong>' . number_format($total, 2, ',', ' ') . ' €</strong>.</p>'
            . '<p>Vous pouvez suivre son avancement depuis votre espace client.</p>'
        );
        return ['Confirmation de commande n°' . $orderId, $body];
    }

    /** @return array{0:string,1:string} */
    public static function reviewInvite(string $prenom, int $orderId): array
    {
        $body = self::wrap(
            'Votre avis nous intéresse',
            '<p>Bonjour ' . View::e($prenom) . ',</p>'
            . '<p>Votre commande n°' . $orderId . ' est terminée. '
            . 'Connectez-vous à votre espace client pour laisser une note et un commentaire.</p>'
        );
        return ['Donnez votre avis sur la commande n°' . $orderId, $body];
    }

    /** @return array{0:string,1:string} */
    public static function materialReturn(string $prenom, int $orderId, int $days, float $fee): array
    {
        $body = self::wrap(
            'Retour du matériel prêté — commande n°' . $orderId,
            '<p>Bonjour ' . View::e($prenom) . ',</p>'
            . '<p>Du matériel vous a été prêté pour votre commande n°' . $orderId . '. '
            . 'Merci de nous contacter pour organiser son retour.</p>'
            . '<p><strong>À défaut de restitution sous ' . $days . ' jours ouvrés, '
            . 'des frais de ' . number_format($fee, 2, ',', ' ') . ' € seront facturés</strong> '
            . '(voir nos CGV).</p>'
        );
        return ['Retour du matériel prêté — commande n°' . $orderId, $body];
    }

    /** @return array{0:string,1:string} */
    public static function employeeAccountCreated(string $email): array
    {
        // IMPORTANT (brief): the password is NEVER included in this email.
        $body = self::wrap(
            'Votre compte employé a été créé',
            '<p>Bonjour,</p>'
            . '<p>Un compte employé a été créé pour l\'adresse ' . View::e($email) . '.</p>'
            . '<p>Pour des raisons de sécurité, votre mot de passe ne figure pas dans cet e-mail. '
            . 'Veuillez contacter votre administrateur pour l\'obtenir.</p>'
        );
        return ['Création de votre compte employé', $body];
    }

    /** @return array{0:string,1:string} */
    public static function contactAck(string $titre): array
    {
        $body = self::wrap(
            'Nous avons bien reçu votre message',
            '<p>Bonjour,</p>'
            . '<p>Votre message « ' . View::e($titre) . ' » a bien été transmis à notre équipe. '
            . 'Nous vous répondrons dans les meilleurs délais.</p>'
        );
        return ['Votre message a bien été reçu', $body];
    }
}
