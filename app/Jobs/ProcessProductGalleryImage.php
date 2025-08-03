<?php

namespace App\Jobs;

use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Foundation\Queue\Queueable;
use Modules\Catalog\Models\ProductGallery;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class ProcessProductGalleryImage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $imagePaths;
    protected $productId;
    protected $reduce;


    /**
     * Create a new job instance.
     */
    public function __construct(array $imagePaths, $productId, $reduce = false)
    {
        $this->imagePaths = $imagePaths;
        $this->productId = $productId;
        $this->reduce = $reduce;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        foreach ($this->imagePaths as $path) {
            $file = storage_path('app/' . $path);
            $imagePath = saveImage(new \Illuminate\Http\File($file), 'product-gallery', $this->reduce);

            ProductGallery::create([
                'product_id' => $this->productId,
                'image' => $imagePath,
            ]);

            // Delete temp file
            Storage::delete($path);
        }
    }
}
