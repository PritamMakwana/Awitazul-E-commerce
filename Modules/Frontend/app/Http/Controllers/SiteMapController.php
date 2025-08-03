<?php

namespace Modules\Frontend\Http\Controllers;

use Carbon\Carbon;
use Modules\Catalog\Models\Product;
use App\Http\Controllers\Controller;
use Modules\Catalog\Models\Category;
use CodeHunger\Admin\Blog\Models\Blog;

class SiteMapController extends Controller
{

    /**
     * Generate the main sitemap index.
     *
     * @method GET /sitemap.xml
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $host = request()->getSchemeAndHttpHost();
        $lastModDate = Carbon::now()->toAtomString();

        $sitemap = '<?xml version="1.0" encoding="UTF-8"?>';
        $sitemap .= '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        $sitemaps = ['pages', 'products', 'blogs', 'categories'];
        foreach ($sitemaps as $map) {
            $sitemap .= '<sitemap>';
            $sitemap .= '<loc>' . $host . '/' . $map . '.sitemap.xml</loc>';
            $sitemap .= '<lastmod>' . $lastModDate . '</lastmod>';
            $sitemap .= '</sitemap>';
        }

        $sitemap .= '</sitemapindex>';

        return response($sitemap, 200)->header('Content-Type', 'application/xml');
    }

    /**
     * Generate the sitemap for static pages.
     *
     * @method GET /pages.sitemap.xml
     * @return \Illuminate\Http\Response
     */
    public function pages()
    {
        $host = request()->getSchemeAndHttpHost();
        $lastModDate = Carbon::now()->toAtomString();

        $urls = [
            '' => 1.0,
            'browse-food' => 0.9,
            'contact-us' => 0.7,
            'quiz' => 0.7,
            'privacy-policy' => 0.7
        ];

        $xml = $this->buildXmlHeader();

        foreach ($urls as $url => $priority) {
            $xml .= $this->buildUrlTag($host . '/' . $url, $lastModDate, $priority);
        }

        $xml .= $this->buildXmlFooter();

        return response($xml, 200)->header('Content-Type', 'application/xml');
    }

    /**
     * Generate the sitemap for products.
     *
     * @method GET /products.sitemap.xml
     * @return \Illuminate\Http\Response
     */
    public function products()
    {
        $host = request()->getSchemeAndHttpHost();
        $products = Product::where('is_featured', '1')
            ->orderBy('updated_at', 'desc')
            ->get();

        $xml = $this->buildXmlHeader();

        foreach ($products as $product) {
            $url = route('product.details', ['slug' => $product->slug]);
            $lastMod = $product->updated_at->toAtomString();
            $xml .= $this->buildUrlTag($url, $lastMod, 0.8);
        }

        $xml .= $this->buildXmlFooter();

        return response($xml, 200)->header('Content-Type', 'application/xml');
    }

    /**
     * Generate the sitemap for blogs.
     *
     * @method GET /blogs.sitemap.xml
     * @return \Illuminate\Http\Response
     */
    public function blogs()
    {
        $host = request()->getSchemeAndHttpHost();
        $blogs = Blog::where('is_published', true)
            ->orderBy('updated_at', 'desc')
            ->get();

        $xml = $this->buildXmlHeader();

        // Main blog pages
        $xml .= $this->buildUrlTag($host . '/filter-blogs', Carbon::now()->toAtomString(), 0.7);

        // Individual blog posts
        foreach ($blogs as $blog) {
            $url = route('blog.details', ['slug' => $blog->slug]);
            $lastMod = $blog->updated_at->toAtomString();
            $xml .= $this->buildUrlTag($url, $lastMod, 0.8);
        }

        $xml .= $this->buildXmlFooter();

        return response($xml, 200)->header('Content-Type', 'application/xml');
    }

    /**
     * Generate the sitemap for categories.
     *
     * @method GET /categories.sitemap.xml
     * @return \Illuminate\Http\Response
     */
    public function categories()
    {
        $host = request()->getSchemeAndHttpHost();
        $categories = Category::orderBy('updated_at', 'desc')
            ->get();

        $xml = $this->buildXmlHeader();

        foreach ($categories as $category) {
            $url = route('category.wise.product', ['slug' => $category->slug]);
            $lastMod = $category->updated_at->toAtomString();
            $xml .= $this->buildUrlTag($url, $lastMod, 0.9);
        }

        $xml .= $this->buildXmlFooter();

        return response($xml, 200)->header('Content-Type', 'application/xml');
    }

    /**
     * Build the XML header.
     *
     * @method internal
     * @return string
     */
    private function buildXmlHeader(): string
    {
        return '<?xml version="1.0" encoding="UTF-8"?>' .
            '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    }

    /**
     * Build the XML footer.
     *
     * @method internal
     * @return string
     */
    private function buildXmlFooter(): string
    {
        return '</urlset>';
    }

    /**
     * Build individual URL tag for XML.
     *
     * @method internal
     * @param string $loc
     * @param string $lastmod
     * @param float $priority
     * @return string
     */
    private function buildUrlTag(string $loc, string $lastmod, float $priority): string
    {
        return '<url>' .
            '<loc>' . htmlspecialchars($loc, ENT_XML1, 'UTF-8') . '</loc>' .
            '<lastmod>' . $lastmod . '</lastmod>' .
            '<priority>' . number_format($priority, 1) . '</priority>' .
            '</url>';
    }
}
