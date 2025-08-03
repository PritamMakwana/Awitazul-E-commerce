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

class ProcessProductVideo implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $videoPath;
    protected $productId;
    protected $videoOldPath;

    /**
     * Create a new job instance.
     */
    public function __construct($videoPath, $productId, $videoOldPath = null)
    {
        $this->videoPath = $videoPath;
        $this->productId = $productId;
        $this->videoOldPath = $videoOldPath;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $file = storage_path('app/' . $this->videoPath);

        $finalPath = saveImageJobFile(new \Illuminate\Http\File($file), 'product-videos', $this->videoOldPath);

        Product::where('id', $this->productId)->update(['video' => $finalPath]);

        Storage::delete($this->videoPath);
    }

    public function failed(\Exception $exception)
    {
        Log::error('Job failed for product ID: ' . $this->productId);
        Log::error('Error: ' . $exception->getMessage());
    }
}
