<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Services\WhatsappApi;
use Illuminate\Support\Facades\Log;

class LogFilesController extends Controller
{
  public function index()
  {
    if (!file_exists(storage_path('logs'))) {
      return [];
    }

    $logFiles = \File::allFiles(storage_path('logs'));

    // Sort files by modified time DESC
    usort($logFiles, function ($a, $b) {
      return -1 * strcmp($a->getMTime(), $b->getMTime());
    });

    return view('log-files', compact('logFiles'));
  }

  public function show($fileName)
  {
    if (file_exists(storage_path('logs/' . $fileName))) {
      $path = storage_path('logs/' . $fileName);

      return response()->file($path, ['content-type' => 'text/plain']);
    }

    return 'Invalid file name.';
  }

  public function download($fileName)
  {
    if (file_exists(storage_path('logs/' . $fileName))) {
      $path = storage_path('logs/' . $fileName);
      $downloadFileName = env('APP_ENV') . '.' . $fileName;

      return response()->download($path, $downloadFileName);
    }

    return 'Invalid file name.';
  }

  public function testLog()
  {
    Log::info('Test writing log');

    return 'Test writing log';
  }

  public function tesWhatsapp($target)
  {
    $whatsAppService = new WhatsappApi();
    $now = now();
    $post = [
      'phone'   => phone_format($target),
      'message' => "Tes kirim whatsapp - {$now}",
      'spintax' => true
    ];
    $res = $whatsAppService->sendMessage($post);

    return response()->json($res);
  }
}
