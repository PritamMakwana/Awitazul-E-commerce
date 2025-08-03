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

class ProcessProductThumbnail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $thumbnailPath;
    protected $productId;
    protected $thumbnailOldPath;

    /**
     * Create a new job instance.
     */
    public function __construct($thumbnailPath, $productId, $thumbnailOldPath = null)
    {
        $this->thumbnailPath = $thumbnailPath;
        $this->productId = $productId;
        $this->thumbnailOldPath = $thumbnailOldPath;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $file = storage_path('app/' . $this->thumbnailPath);

        $finalPath = saveImageJob(new \Illuminate\Http\File($file), 'product-thumbnails', $this->thumbnailOldPath);

        Product::where('id', $this->productId)->update(['thumbnail' => $finalPath]);

        Storage::delete($this->thumbnailPath);
    }

    public function failed(\Exception $exception)
    {
        Log::error('Job failed for product ID: ' . $this->productId);
        Log::error('Error: ' . $exception->getMessage());
    }
}
