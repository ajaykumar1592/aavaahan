<?php

namespace App\Notifications\System;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SupportTicketNotification extends Notification implements ShouldQueue
{
  use Queueable;

  protected $ticketId;
  protected $update;

  public function __construct($ticketId, $update)
  {
    $this->ticketId = $ticketId;
    $this->update = $update;
  }

  public function via($notifiable)
  {
    return ['mail', 'database'];
  }

  public function toMail($notifiable)
  {
    return (new MailMessage)
      ->subject('Support Ticket Update #' . $this->ticketId)
      ->line('Your support ticket has been updated.')
      ->line($this->update)
      ->action('View Ticket', url('/support/' . $this->ticketId));
  }

  public function toArray($notifiable)
  {
    return [
      'ticket_id' => $this->ticketId,
      'message' => 'Support ticket updated.',
    ];
  }
}
