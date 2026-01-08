<?php

namespace App\Notifications\System;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Review;

class ReviewReceivedNotification extends Notification implements ShouldQueue
{
  use Queueable;

  protected $review;

  public function __construct(Review $review)
  {
    $this->review = $review;
  }

  public function via($notifiable)
  {
    return ['mail', 'database'];
  }

  public function toMail($notifiable)
  {
    return (new MailMessage)
      ->subject('New Review Received')
      ->line('You received a ' . $this->review->rating . ' star review.')
      ->action('View Review', url('/reviews/' . $this->review->id));
  }

  public function toArray($notifiable)
  {
    return [
      'review_id' => $this->review->id,
      'rating' => $this->review->rating,
      'message' => 'New review received.',
    ];
  }
}
