<?php

namespace App\Listeners;

use Illuminate\Mail\Events\MessageSending;
use Symfony\Component\Mime\Address;

/**
 * Alinea automáticamente el encabezado `From` con la cuenta SMTP seleccionada
 * cuando el proveedor lo exige (p. ej. Office 365, Hosting directo o Amazon SES).
 */
class AlignOutgoingFromAddress
{
    public function handle(MessageSending $event): void
    {
        $mailerName = (string) ($event->data['mailer'] ?? config('mail.default'));
        if ($mailerName === '' || in_array($mailerName, ['array', 'log', 'null'], true)) {
            return;
        }

        $mailerConfig = config("mail.mailers.{$mailerName}");
        if (! is_array($mailerConfig) || empty($mailerConfig['force_from'])) {
            return;
        }

        $targetAddress = trim((string) data_get($mailerConfig, 'from.address', ''));
        if ($targetAddress === '' || ! filter_var($targetAddress, FILTER_VALIDATE_EMAIL)) {
            return;
        }

        $targetName = trim((string) data_get($mailerConfig, 'from.name', config('mail.from.name', 'SIRISCALI')));

        $currentFrom = $event->message->getFrom();
        $firstFrom = $currentFrom[0] ?? null;

        if ($firstFrom instanceof Address) {
            if (strcasecmp($firstFrom->getAddress(), $targetAddress) === 0) {
                $this->stripConflictingEnvelopeHeaders($event->message, $targetAddress);
                return;
            }

            $existingName = trim($firstFrom->getName());
            if ($existingName !== '' && ! str_contains($existingName, '@')) {
                $targetName = $existingName;
            }
        }

        $event->message->from(new Address($targetAddress, $targetName));
        $this->stripConflictingEnvelopeHeaders($event->message, $targetAddress);
    }

    private function stripConflictingEnvelopeHeaders(\Symfony\Component\Mime\Email $message, string $targetAddress): void
    {
        $headers = $message->getHeaders();

        foreach (['Sender', 'Return-Path'] as $headerName) {
            if (! $headers->has($headerName)) {
                continue;
            }

            $headerValue = (string) $headers->get($headerName)?->getBodyAsString();
            if ($headerValue === '' || stripos($headerValue, $targetAddress) === false) {
                $headers->remove($headerName);
            }
        }
    }
}

