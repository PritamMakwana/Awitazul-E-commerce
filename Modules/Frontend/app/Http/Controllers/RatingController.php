<?php

namespace Modules\Frontend\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Modules\Catalog\Models\Product;
use App\Http\Controllers\Controller;
use CodeHunger\Admin\ProductsQualityQuiz\Models\ProductsQualityQuiz;
use CodeHunger\Admin\ProductsQualityQuiz\Models\ProductRatingAverage;

class RatingController extends Controller
{

    /**
     * Submit the quality quiz ratings and update product average ratings.
     *
     * @method POST /quality-quiz/submit
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function submitQualityQuiz(Request $request)
    {
        try {
            $validated = $request->validate([
                'product_id' => 'required|exists:products,id',
                'attention_rating' => 'nullable|in:very_bad,bad,average,good,very_good',
                'product_quality_rating' => 'nullable|in:very_bad,bad,average,good,very_good',
                'recommendation_rating' => 'nullable|in:very_bad,bad,average,good,very_good',
            ]);

            // Save the individual rating
            $quiz = ProductsQualityQuiz::create([
                'product_id' => $validated['product_id'],
                'question_1' => 'How would you rate the attention of our representative?',
                'answer_1' => $validated['attention_rating'] ?? '',
                'question_2' => 'How do you rate the quality of our products?',
                'answer_2' => $validated['product_quality_rating']  ?? '',
                'question_3' => 'Would you recommend our products and services to others?',
                'answer_3' => $validated['recommendation_rating']  ?? '',
            ]);

            // Calculate and update averages
            $this->calculateAverages($validated['product_id']);

            return response()->json(['success' => true, 'message' => 'Thank you for your feedback!']);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => 'Something went wrong.', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Calculate average ratings for a given product.
     *
     * @method INTERNAL
     * @param int $productId
     * @return void
     */
    protected function calculateAverages($productId)
    {
        try {
            $ratings = ProductsQualityQuiz::where('product_id', $productId)->get();

            if ($ratings->count() > 0) {
                // Calculate averages for each question
                $attentionRatings = $ratings->pluck('answer_1');
                $qualityRatings = $ratings->pluck('answer_2');
                $recommendationRatings = $ratings->pluck('answer_3');

                // Convert ratings to numerical values for calculation
                $ratingMap = [
                    'very_bad' => 1,
                    'bad' => 2,
                    'neutral' => 3,
                    'good' => 4,
                    'very_good' => 5
                ];

                $attentionAvg = $this->calculateAverage($attentionRatings, $ratingMap);
                $qualityAvg = $this->calculateAverage($qualityRatings, $ratingMap);
                $recommendationAvg = $this->calculateAverage($recommendationRatings, $ratingMap);

                // Update or create the average record
                ProductRatingAverage::updateOrCreate(
                    ['product_id' => $productId],
                    [
                        'question_1_average' => __('frontend.how-would-you-rate-the-attention-of-our-representation'),
                        'answer_1_average' => $this->getTextualAverage($attentionAvg),
                        'question_2_average' => __('frontend.how-do-you-rate-the-quality-of-our-products'),
                        'answer_2_average' => $this->getTextualAverage($qualityAvg),
                        'question_3_average' => __('frontend.would-you-recommend-our-products-and-services'),
                        'answer_3_average' => $this->getTextualAverage($recommendationAvg),
                    ]
                );
            }
        } catch (Exception $e) {
            logger()->error('Failed to calculate averages: ' . $e->getMessage());
        }
    }

    /**
     * Convert ratings to numeric average.
     *
     * @method INTERNAL
     * @param \Illuminate\Support\Collection $ratings
     * @param array $ratingMap
     * @return float
     */
    protected function calculateAverage($ratings, $ratingMap)
    {
        $total = 0;
        $count = $ratings->count();

        foreach ($ratings as $rating) {
            $total += $ratingMap[$rating] ?? 3; // default to neutral if invalid
        }

        return $count > 0 ? $total / $count : 0;
    }

    /**
     * Get textual representation of numeric average.
     *
     * @method INTERNAL
     * @param float $numericAverage
     * @return string
     */
    protected function getTextualAverage($numericAverage)
    {
        if ($numericAverage >= 4.5) return 'very_good';
        if ($numericAverage >= 3.5) return 'good';
        if ($numericAverage >= 2.5) return 'neutral';
        if ($numericAverage >= 1.5) return 'bad';
        return 'very_bad';
    }


    /**
     * Display the product quality review page with paginated product rating averages.
     *
     * @method GET /products/quality-review
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View|\Illuminate\Http\JsonResponse
     */
    public function getProductQualityReview()
    {
        try {
            seo()->setTitle(getTranslatedConfig('product_quality_review_meta_title', 'en_product_quality_review_meta_title'))
                ->setDescription(getTranslatedConfig('product_quality_review_meta_description', 'en_product_quality_review_meta_description'))
                ->setKeywords(getTranslatedConfig('product_quality_review_meta_keywords', 'en_product_quality_review_meta_keywords'));

            $products = Product::with('ratingAverage')
                ->whereHas('ratingAverage')
                ->paginate(12);

            if (request()->ajax()) {
                return response()->json([
                    'html' => view('frontend::homepage.partials.review-product-list', compact('products'))->render(),
                    'next_page_url' => $products->nextPageUrl()
                ]);
            }

            if ($products->isEmpty()) {
                return view('frontend::rating.product-quality-review', [
                    'products' => $products,
                    'emptyState' => true
                ]);
            }

            return view('frontend::rating.product-quality-review', compact('products'));
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong while loading product reviews.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
