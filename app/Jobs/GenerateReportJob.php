<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class GenerateReportJob implements ShouldQueue
{
  use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

  protected $user;
  protected $reportType;
  protected $data;

  public function __construct(User $user, $reportType, $data)
  {
    $this->user = $user;
    $this->reportType = $reportType;
    $this->data = $data;
  }

  public function handle()
  {
    Log::info("Generating {$this->reportType} report for User ID: {$this->user->id}");

    // Simulate PDF generation
    $content = "Report Type: {$this->reportType}\nData: " . json_encode($this->data);
    $fileName = 'reports/' . $this->reportType . '_' . time() . '.txt'; // Using txt/csv as placeholder for PDF

    Storage::disk('local')->put($fileName, $content);

    // Notify user with download link (simulated)
    Log::info("Report generated: {$fileName}");
    // $this->user->notify(new ReportGeneratedNotification($fileName));
  }
}
