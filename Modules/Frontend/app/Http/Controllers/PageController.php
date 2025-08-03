<?php

namespace Modules\Frontend\Http\Controllers;

use App\Http\Controllers\Controller;

class PageController extends Controller
{

    /**
     * Display the privacy policy page.
     *
     * @method GET /privacy-policy
     * privacy.policy
     * @param void
     * @return \Illuminate\Contracts\View\View
     */
    public function privacyPolicy()
    {
        seo()->setTitle(getTranslatedConfig('home_meta_title', 'en_home_meta_title'))
            ->setDescription(getTranslatedConfig('home_meta_description', 'en_home_meta_description'))
            ->setKeywords(getTranslatedConfig('home_meta_keywords', 'en_home_meta_keywords'));

        return view('frontend::pages.privacy-policy');
    }

    /**
     * Display the return policy page.
     *
     * @method GET /return-policy
     * return.policy
     * @param void
     * @return \Illuminate\Contracts\View\View
     */
    public function returnPolicy()
    {
        seo()->setTitle(getTranslatedConfig('home_meta_title', 'en_home_meta_title'))
            ->setDescription(getTranslatedConfig('home_meta_description', 'en_home_meta_description'))
            ->setKeywords(getTranslatedConfig('home_meta_keywords', 'en_home_meta_keywords'));

        return view('frontend::pages.return-policy');
    }
}
