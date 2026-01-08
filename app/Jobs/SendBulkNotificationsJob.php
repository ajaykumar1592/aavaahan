<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;
use App\Models\User;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Log;

class SendBulkNotificationsJob implements ShouldQueue
{
  use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

  protected $userIds;
  protected $notificationClass;

  public function __construct(array $userIds, $notificationClass)
  {
    $this->userIds = $userIds;
    $this->notificationClass = $notificationClass;
  }

  public function handle()
  {
    User::whereIn('id', $this->userIds)->chunk(100, function ($users) {
      foreach ($users as $user) {
        try {
          $user->notify(new $this->notificationClass($user));
        } catch (\Exception $e) {
          Log::error("Failed to notify user ID: {$user->id}. Error: " . $e->getMessage());
        }
      }
    });
  }
}
