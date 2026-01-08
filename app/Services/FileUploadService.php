<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Exception;

class FileUploadService
{
  public function uploadImage(UploadedFile $file, string $folder, bool $resize = true): string
  {
    $this->validateImage($file);

    $filename = $this->generateFileName($file->getClientOriginalName());

    // Resize logic would be here if 'intervention/image' was installed

    $path = $file->storeAs($folder, $filename, 'public'); // storing in storage/app/public

    return '/storage/' . $path;
  }

  public function uploadDocument(UploadedFile $file, string $folder): string
  {
    $this->validateDocument($file);

    $filename = $this->generateFileName($file->getClientOriginalName());
    $path = $file->storeAs($folder, $filename, 'public');

    return '/storage/' . $path;
  }

  public function deleteFile(string $path): bool
  {
    $relativePath = str_replace('/storage/', '', $path);
    if (Storage::disk('public')->exists($relativePath)) {
      return Storage::disk('public')->delete($relativePath);
    }
    return false;
  }

  public function generateFileName(string $originalName): string
  {
    $extension = pathinfo($originalName, PATHINFO_EXTENSION);
    return uniqid('file_') . '_' . time() . '.' . $extension;
  }

  public function validateImage(UploadedFile $file): void
  {
    if (!in_array($file->getMimeType(), ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'])) {
      throw new Exception("Invalid image format.");
    }
  }

  public function validateDocument(UploadedFile $file): void
  {
    if (!in_array($file->getMimeType(), ['application/pdf', 'image/jpeg', 'image/png'])) {
      throw new Exception("Invalid document format.");
    }
  }
}
