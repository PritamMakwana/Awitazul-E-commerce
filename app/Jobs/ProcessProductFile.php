<?php

namespace App\Jobs;

use Illuminate\Support\Facades\Log;
use Modules\Catalog\Models\Product;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class ProcessProductFile implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $pdfPath;
    protected $productId;
    protected $pdfOldPath;

    /**
     * Create a new job instance.
     */
    public function __construct($pdfPath, $productId, $pdfOldPath = null)
    {
        $this->pdfPath = $pdfPath;
        $this->productId = $productId;
        $this->pdfOldPath = $pdfOldPath;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $file = storage_path('app/' . $this->pdfPath);

        $finalPath = saveImageJobFile(new \Illuminate\Http\File($file), 'product-pdfs', $this->pdfOldPath);

        Product::where('id', $this->productId)->update(['pdf_file' => $finalPath]);

        Storage::delete($this->pdfPath);
    }

    public function failed(\Exception $exception)
    {
        Log::error('Job failed for product ID: ' . $this->productId);
        Log::error('Error: ' . $exception->getMessage());
    }
}
