<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Small server-side validation helper. Collects field errors so a form can be
 * re-rendered with messages. All user input is validated server-side
 * (security baseline), never trusting client-side checks alone.
 */
final class Validator
{
    /** @var array<string, string> */
    private array $errors = [];

    /** @var array<string, mixed> */
    private array $data;

    /** @param array<string, mixed> $data */
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function value(string $field): string
    {
        return trim((string) ($this->data[$field] ?? ''));
    }

    public function required(string $field, string $label): self
    {
        if ($this->value($field) === '') {
            $this->addError($field, "Le champ « {$label} » est obligatoire.");
        }
        return $this;
    }

    public function email(string $field, string $label = 'e-mail'): self
    {
        $v = $this->value($field);
        if ($v !== '' && !filter_var($v, FILTER_VALIDATE_EMAIL)) {
            $this->addError($field, "L'adresse {$label} n'est pas valide.");
        }
        return $this;
    }

    public function maxLength(string $field, int $max, string $label): self
    {
        if (mb_strlen($this->value($field)) > $max) {
            $this->addError($field, "Le champ « {$label} » ne doit pas dépasser {$max} caractères.");
        }
        return $this;
    }

    /**
     * French mobile / phone format (10 digits, optional +33). Lenient but useful.
     */
    public function phone(string $field, string $label = 'téléphone'): self
    {
        $v = $this->value($field);
        if ($v !== '' && !preg_match('/^(?:\+33|0)\d{9}$/', preg_replace('/[\s.]/', '', $v))) {
            $this->addError($field, "Le numéro de {$label} n'est pas valide (format attendu : 0612345678).");
        }
        return $this;
    }

    /**
     * Password policy from the brief: >= 10 chars, >= 1 uppercase, >= 1
     * lowercase, >= 1 digit, >= 1 special character.
     */
    public function password(string $field, string $label = 'mot de passe'): self
    {
        $v = (string) ($this->data[$field] ?? '');
        if (strlen($v) < 10
            || !preg_match('/[A-Z]/', $v)
            || !preg_match('/[a-z]/', $v)
            || !preg_match('/\d/', $v)
            || !preg_match('/[^A-Za-z0-9]/', $v)) {
            $this->addError(
                $field,
                "Le {$label} doit contenir au moins 10 caractères, dont une majuscule, "
                . 'une minuscule, un chiffre et un caractère spécial.'
            );
        }
        return $this;
    }

    public function matches(string $field, string $otherField, string $label): self
    {
        if (($this->data[$field] ?? null) !== ($this->data[$otherField] ?? null)) {
            $this->addError($field, "La confirmation du {$label} ne correspond pas.");
        }
        return $this;
    }

    public function accepted(string $field, string $message): self
    {
        if (empty($this->data[$field])) {
            $this->addError($field, $message);
        }
        return $this;
    }

    public function addError(string $field, string $message): void
    {
        $this->errors[$field] ??= $message;
    }

    public function fails(): bool
    {
        return $this->errors !== [];
    }

    /** @return array<string, string> */
    public function errors(): array
    {
        return $this->errors;
    }
}
