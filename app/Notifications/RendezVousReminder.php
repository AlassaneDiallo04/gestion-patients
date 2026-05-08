<?php

namespace App\Notifications;

use App\Models\RendezVous;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RendezVousReminder extends Notification implements ShouldQueue
{
    use Queueable;

    protected $rendezVous;
    protected $type;

    public function __construct(RendezVous $rendezVous, $type = 'reminder')
    {
        $this->rendezVous = $rendezVous;
        $this->type = $type;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        $patient = $this->rendezVous->patient;
        $medecin = $this->rendezVous->medecin;
        $date = $this->rendezVous->appointment_date->format('d/m/Y');
        $heure = $this->rendezVous->appointment_date->format('H:i');

        if ($this->type == 'confirmation') {
            return (new MailMessage)
                ->subject('Confirmation de votre rendez-vous - Gestion Patients')
                ->greeting('Bonjour ' . $patient->first_name . ' ' . $patient->last_name . ' !')
                ->line('Votre rendez-vous a été confirmé avec les détails suivants :')
                ->line('**Médecin :** Dr. ' . $medecin->first_name . ' ' . $medecin->last_name)
                ->line('**Spécialité :** ' . $medecin->specialty)
                ->line('**Date :** ' . $date)
                ->line('**Heure :** ' . $heure)
                ->line('**Motif :** ' . ($this->rendezVous->reason ?? 'Consultation générale'))
                ->action('Voir mon rendez-vous', url('/patient/mes-rendez-vous'))
                ->line('Merci de votre confiance !');
        }

        if ($this->type == 'reminder') {
            return (new MailMessage)
                ->subject('Rappel : Votre rendez-vous dans 24h - Gestion Patients')
                ->greeting('Bonjour ' . $patient->first_name . ' ' . $patient->last_name . ' !')
                ->line('Ce message est pour vous rappeler que vous avez un rendez-vous **demain** :')
                ->line('**Médecin :** Dr. ' . $medecin->first_name . ' ' . $medecin->last_name)
                ->line('**Spécialité :** ' . $medecin->specialty)
                ->line('**Date :** ' . $date)
                ->line('**Heure :** ' . $heure)
                ->line('**Adresse :** ' . $medecin->address)
                ->line('N\'oubliez pas d\'apporter vos documents médicaux.')
                ->action('Voir détails', url('/patient/mes-rendez-vous'))
                ->line('À demain !');
        }

        if ($this->type == 'cancelled') {
            return (new MailMessage)
                ->subject('Annulation de votre rendez-vous - Gestion Patients')
                ->greeting('Bonjour ' . $patient->first_name . ' ' . $patient->last_name . ' !')
                ->line('Nous vous informons que votre rendez-vous du ' . $date . ' à ' . $heure . ' a été **annulé**.')
                ->line('Vous pouvez prendre un nouveau rendez-vous depuis votre espace patient.')
                ->action('Prendre un nouveau rendez-vous', url('/patient/mes-rendez-vous'))
                ->line('Toutes nos excuses pour ce désagrément.');
        }

        return (new MailMessage)
            ->subject('Information sur votre rendez-vous - Gestion Patients')
            ->line('Détails de votre rendez-vous :')
            ->line('Date : ' . $date)
            ->line('Heure : ' . $heure)
            ->action('Voir mon rendez-vous', url('/patient/mes-rendez-vous'));
    }

    public function toDatabase($notifiable)
    {
        return [
            'rendez_vous_id' => $this->rendezVous->id,
            'patient_name' => $this->rendezVous->patient->full_name,
            'medecin_name' => $this->rendezVous->medecin->full_name,
            'appointment_date' => $this->rendezVous->appointment_date->format('d/m/Y H:i'),
            'type' => $this->type,
            'message' => $this->getDatabaseMessage(),
        ];
    }

    protected function getDatabaseMessage()
    {
        $date = $this->rendezVous->appointment_date->format('d/m/Y H:i');

        if ($this->type == 'confirmation') {
            return 'Votre rendez-vous du ' . $date . ' a été confirmé.';
        }
        if ($this->type == 'reminder') {
            return 'Rappel : Vous avez un rendez-vous demain à ' . $date;
        }
        if ($this->type == 'cancelled') {
            return 'Votre rendez-vous du ' . $date . ' a été annulé.';
        }
        return 'Information concernant votre rendez-vous du ' . $date;
    }
}
