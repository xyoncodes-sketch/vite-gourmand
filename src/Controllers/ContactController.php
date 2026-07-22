<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;
use App\Models\ContactMessage;
use App\Services\Emails;
use App\Services\Mailer;

final class ContactController
{
    public function show(): void
    {
        View::render('contact/form', ['title' => 'Contact', 'old' => [], 'errors' => []]);
    }

    public function submit(): void
    {
        Csrf::check();

        $v = new Validator($_POST);
        $v->required('titre', 'Titre')->maxLength('titre', 150, 'Titre')
          ->required('email', 'E-mail')->email('email')
          ->required('description', 'Description');

        if ($v->fails()) {
            View::render('contact/form', ['title' => 'Contact', 'old' => $_POST, 'errors' => $v->errors()]);
            return;
        }

        $titre = $v->value('titre');
        $email = $v->value('email');
        $desc  = $v->value('description');

        ContactMessage::create($titre, $email, $desc);

        // Send to the company mailbox.
        $cfg = (require BASE_PATH . '/config/config.php')['mail'];
        $body = '<p><strong>De :</strong> ' . View::e($email) . '</p>'
              . '<p><strong>Sujet :</strong> ' . View::e($titre) . '</p>'
              . '<p>' . nl2br(View::e($desc)) . '</p>';
        Mailer::send($cfg['from_addr'], $cfg['from_name'], '[Contact] ' . $titre, $body);

        // Acknowledge to the sender.
        [$subject, $ackBody] = Emails::contactAck($titre);
        Mailer::send($email, '', $subject, $ackBody);

        Session::flash('success', 'Votre message a bien été envoyé. Nous vous répondrons rapidement.');
        header('Location: /contact');
        exit;
    }
}
