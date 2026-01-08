<?php

namespace App\Notifications\System;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewMessageNotification extends Notification implements ShouldQueue
{
  use Queueable;

  protected $messageContent;
  protected $sender;

  public function __construct($messageContent, $sender)
  {
    $this->messageContent = $messageContent;
    $this->sender = $sender;
  }

  public function via($notifiable)
  {
    return ['mail', 'database'];
  }

  public function toMail($notifiable)
  {
    return (new MailMessage)
      ->subject('New Message from ' . $this->sender->name)
      ->line('You have received a new message.')
      ->line('"' . substr($this->messageContent, 0, 100) . '..."')
      ->action('Read Message', url('/messages'));
  }

  public function toArray($notifiable)
  {
    return [
      'sender_id' => $this->sender->id,
      'message' => 'New message received.',
    ];
  }
}
