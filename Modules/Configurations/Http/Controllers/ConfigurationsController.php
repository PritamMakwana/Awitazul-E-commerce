<?php

namespace Modules\Configurations\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Configurations\Entities\Configurations;
use App\Models\Timezone;
use Illuminate\Support\Facades\Session;

class ConfigurationsController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        $timezones = Timezone::Orderby('offset')->get();
        return view('configurations::index', compact('timezones'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('configurations::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     * @method POST
     * @url /configurations/save/
     */
    public function store(Request $request)
    {
        $validator =  $request->validate([
            'config_app_logo' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'config_app_favicon_icon' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'config_login_image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = $request->except('_token');

        $data['config_company_name'] = strip_tags($request->config_company_name);
        $data['config_company_address'] = strip_tags($request->config_company_address);
        $data['config_app_name'] = strip_tags($request->config_app_name);


        //banner
        $data['banner_sub_title'] = strip_tags($request->banner_sub_title);
        $data['banner_sub_title_font_size'] = strip_tags($request->banner_sub_title_font_size);
        $data['banner_sub_title_color'] = strip_tags($request->banner_sub_title_color);
        $data['banner_sub_title_bg_color'] = strip_tags($request->banner_sub_title_bg_color);
        $data['banner_sub_title_font_family'] = strip_tags($request->banner_sub_title_font_family);
        $data['banner_title'] = strip_tags($request->banner_title);
        $data['banner_title_font_size'] = strip_tags($request->banner_title_font_size);
        $data['banner_title_color'] = strip_tags($request->banner_title_color);
        $data['banner_title_font_family'] = strip_tags($request->banner_title_font_family);
        $data['banner_description'] = strip_tags($request->banner_description);
        $data['banner_description_font_size'] = strip_tags($request->banner_description_font_size);
        $data['banner_description_color'] = strip_tags($request->banner_description_color);
        $data['banner_description_font_family'] = strip_tags($request->banner_description_font_family);
        $data['banner_image'] = $this->handleImage($request, 'banner_image', 'configuration');
        $data['banner_image_tablet'] = $this->handleImage($request, 'banner_image_tablet', 'configuration');
        $data['banner_image_mobile'] = $this->handleImage($request, 'banner_image_mobile', 'configuration');
        $data['secondary_banner_image'] = $this->handleImage($request, 'secondary_banner_image', 'configuration');

        // our-services
        for ($i = 1; $i <= 4; $i++) {
            $data["service_{$i}_icon"] = strip_tags($request->input("service_{$i}_icon"));
            $data["service_{$i}_heading"] = strip_tags($request->input("service_{$i}_heading"));
            $data["service_{$i}_heading_font_size"] = strip_tags($request->input("service_{$i}_heading_font_size"));
            $data["service_{$i}_heading_font_family"] = strip_tags($request->input("service_{$i}_heading_font_family"));
            $data["service_{$i}_heading_color"] = strip_tags($request->input("service_{$i}_heading_color"));
            $data["service_{$i}_sub_heading"] = strip_tags($request->input("service_{$i}_sub_heading"));
            $data["service_{$i}_sub_heading_font_size"] = strip_tags($request->input("service_{$i}_sub_heading_font_size"));
            $data["service_{$i}_sub_heading_font_family"] = strip_tags($request->input("service_{$i}_sub_heading_font_family"));
            $data["service_{$i}_sub_heading_color"] = strip_tags($request->input("service_{$i}_sub_heading_color"));
        }

        // portfolio
        $data['portfolio_title'] = strip_tags($request->portfolio_title);
        $data['portfolio_title_font_size'] = strip_tags($request->portfolio_title_font_size);
        $data['portfolio_title_color'] = strip_tags($request->portfolio_title_color);
        $data['portfolio_title_font_family'] = strip_tags($request->portfolio_title_font_family);

        $data['portfolio_desc'] = strip_tags($request->portfolio_desc);
        $data['portfolio_desc_font_size'] = strip_tags($request->portfolio_desc_font_size);
        $data['portfolio_desc_color'] = strip_tags($request->portfolio_desc_color);
        $data['portfolio_desc_font_family'] = strip_tags($request->portfolio_desc_font_family);

        //banner
        $data['banner_2_sub_title'] = strip_tags($request->banner_2_sub_title);
        $data['banner_2_sub_title_font_size'] = strip_tags($request->banner_2_sub_title_font_size);
        $data['banner_2_sub_title_color'] = strip_tags($request->banner_2_sub_title_color);
        $data['banner_2_sub_title_font_family'] = strip_tags($request->banner_2_sub_title_font_family);
        $data['banner_2_title'] = strip_tags($request->banner_2_title);
        $data['banner_2_title_font_size'] = strip_tags($request->banner_2_title_font_size);
        $data['banner_2_title_color'] = strip_tags($request->banner_2_title_color);
        $data['banner_2_title_font_family'] = strip_tags($request->banner_2_title_font_family);
        $data['banner_2_description'] = strip_tags($request->banner_2_description);
        $data['banner_2_description_font_size'] = strip_tags($request->banner_2_description_font_size);
        $data['banner_2_description_color'] = strip_tags($request->banner_2_description_color);
        $data['banner_2_description_font_family'] = strip_tags($request->banner_2_description_font_family);
        $data['banner_2_image'] = $this->handleImage($request, 'banner_2_image', 'configuration');

        // Handling footer settings
        $data['footer_sub_title'] = strip_tags($request->footer_sub_title);
        $data['footer_sub_title_font_size'] = strip_tags($request->footer_sub_title_font_size);
        $data['footer_sub_title_color'] = strip_tags($request->footer_sub_title_color);
        $data['footer_sub_title_font_family'] = strip_tags($request->footer_sub_title_font_family);

        $data['footer_title'] = strip_tags($request->footer_title);
        $data['footer_title_font_size'] = strip_tags($request->footer_title_font_size);
        $data['footer_title_color'] = strip_tags($request->footer_title_color);
        $data['footer_title_font_family'] = strip_tags($request->footer_title_font_family);

        $data['footer_description'] = strip_tags($request->footer_description);
        $data['footer_description_font_size'] = strip_tags($request->footer_description_font_size);
        $data['footer_description_color'] = strip_tags($request->footer_description_color);
        $data['footer_description_font_family'] = strip_tags($request->footer_description_font_family);

        $data['footer_text'] = strip_tags($request->footer_text);

        $data['facebook_link'] = strip_tags($request->facebook_link);
        $data['twitter_link'] = strip_tags($request->twitter_link);
        $data['linkedin_link'] = strip_tags($request->linkedin_link);
        $data['instagram_link'] = strip_tags($request->instagram_link);
        $data['google_plus_gmail'] = strip_tags($request->google_plus_gmail);

        //set appication favicon icon
        $data['config_app_favicon_icon'] = $this->handleImage($request, 'config_app_favicon_icon', 'configuration');

        //set appication login image
        $data['config_login_image'] = $this->handleImage($request, 'config_login_image', 'configuration');
        $data['website_front_logo'] = $this->handleImage($request, 'website_front_logo', 'configuration');
        $data['config_app_logo'] = $this->handleImage($request, 'config_app_logo', 'configuration');

        if (!isset($data['config_is_footer_fixed'])) {
            $data['config_is_footer_fixed'] = NULL;
        }
        if (!isset($data['config_is_header_fixed'])) {
            $data['config_is_header_fixed'] = NULL;
        }
        if (!isset($data['config_is_sidebar_fixed'])) {
            $data['config_is_sidebar_fixed'] = NULL;
        }
        if (!isset($data['config_is_checked_notification'])) {
            $data['config_is_checked_notification'] = NULL;
        }
        $data['config_certificate_quality'] = $request->config_certificate_quality;


        // login page
        // Store font and color settings for login page
        $data['login_sub_heading'] = strip_tags($request->login_sub_heading);
        $data['login_sub_heading_font_size'] = strip_tags($request->login_sub_heading_font_size);
        $data['login_sub_heading_color'] = strip_tags($request->login_sub_heading_color);
        $data['login_sub_heading_font_family'] = strip_tags($request->login_sub_heading_font_family);

        $data['login_heading'] = strip_tags($request->login_heading);
        $data['login_heading_font_size'] = strip_tags($request->login_heading_font_size);
        $data['login_heading_color'] = strip_tags($request->login_heading_color);
        $data['login_heading_font_family'] = strip_tags($request->login_heading_font_family);

        $data['login_description'] = strip_tags($request->login_description);
        $data['login_description_font_size'] = strip_tags($request->login_description_font_size);
        $data['login_description_color'] = strip_tags($request->login_description_color);
        $data['login_description_font_family'] = strip_tags($request->login_description_font_family);

        $data['login_page_side_image'] = $this->handleImage($request, 'login_page_side_image', 'configuration');

        // register page
        $data['register_sub_heading'] = strip_tags($request->register_sub_heading);
        $data['register_sub_heading_font_size'] = strip_tags($request->register_sub_heading_font_size);
        $data['register_sub_heading_font_family'] = strip_tags($request->register_sub_heading_font_family);
        $data['register_sub_heading_color'] = strip_tags($request->register_sub_heading_color);

        $data['register_heading'] = strip_tags($request->register_heading);
        $data['register_heading_font_size'] = strip_tags($request->register_heading_font_size);
        $data['register_heading_font_family'] = strip_tags($request->register_heading_font_family);
        $data['register_heading_color'] = strip_tags($request->register_heading_color);

        $data['register_description'] = strip_tags($request->register_description);
        $data['register_description_font_size'] = strip_tags($request->register_description_font_size);
        $data['register_description_font_family'] = strip_tags($request->register_description_font_family);
        $data['register_description_color'] = strip_tags($request->register_description_color);

        $data['register_page_side_image'] = $this->handleImage($request, 'register_page_side_image', 'configuration');


        // browse food
        $data['browse_food_sub_heading'] = strip_tags($request->browse_food_sub_heading);
        $data['browse_sub_heading_font_size'] = strip_tags($request->browse_sub_heading_font_size);
        $data['browse_sub_heading_font_family'] = strip_tags($request->browse_sub_heading_font_family);
        $data['browse_sub_heading_color'] = strip_tags($request->browse_sub_heading_color);

        $data['browse_food_heading'] = strip_tags($request->browse_food_heading);
        $data['browse_heading_font_size'] = strip_tags($request->browse_heading_font_size);
        $data['browse_heading_font_family'] = strip_tags($request->browse_heading_font_family);
        $data['browse_heading_color'] = strip_tags($request->browse_heading_color);

        $data['browse_food_service_icon_1'] = strip_tags($request->browse_food_service_icon_1);
        $data['browse_food_service_number_1'] = strip_tags($request->browse_food_service_number_1);
        $data['browse_food_service_name_1'] = strip_tags($request->browse_food_service_name_1);
        $data['browse_food_service_name_1_font_size'] = strip_tags($request->browse_food_service_name_1_font_size);
        $data['browse_food_service_name_1_font_family'] = strip_tags($request->browse_food_service_name_1_font_family);
        $data['browse_food_service_name_1_color'] = strip_tags($request->browse_food_service_name_1_color);

        $data['browse_food_service_icon_2'] = strip_tags($request->browse_food_service_icon_2);
        $data['browse_food_service_number_2'] = strip_tags($request->browse_food_service_number_2);
        $data['browse_food_service_name_2'] = strip_tags($request->browse_food_service_name_2);
        $data['browse_food_service_name_2_font_size'] = strip_tags($request->browse_food_service_name_2_font_size);
        $data['browse_food_service_name_2_font_family'] = strip_tags($request->browse_food_service_name_2_font_family);
        $data['browse_food_service_name_2_color'] = strip_tags($request->browse_food_service_name_2_color);

        $data['browse_food_service_icon_3'] = strip_tags($request->browse_food_service_icon_3);
        $data['browse_food_service_number_3'] = strip_tags($request->browse_food_service_number_3);
        $data['browse_food_service_name_3'] = strip_tags($request->browse_food_service_name_3);
        $data['browse_food_service_name_3_font_size'] = strip_tags($request->browse_food_service_name_3_font_size);
        $data['browse_food_service_name_3_font_family'] = strip_tags($request->browse_food_service_name_3_font_family);
        $data['browse_food_service_name_3_color'] = strip_tags($request->browse_food_service_name_3_color);

        // Testimonial
        $data['testimonial_background_image'] = $this->handleImage($request, 'testimonial_background_image', 'configuration');



        // footer services
        $data['footer_service_icon_1'] = strip_tags($request->footer_service_icon_1);
        $data['footer_service_description_1'] = strip_tags($request->footer_service_description_1);
        $data['footer_service_description_1_font_size'] = strip_tags($request->footer_service_description_1_font_size);
        $data['footer_service_description_1_font_family'] = strip_tags($request->footer_service_description_1_font_family);
        $data['footer_service_description_1_color'] = strip_tags($request->footer_service_description_1_color);

        $data['footer_service_icon_2'] = strip_tags($request->footer_service_icon_2);
        $data['footer_service_description_2'] = strip_tags($request->footer_service_description_2);
        $data['footer_service_description_2_font_size'] = strip_tags($request->footer_service_description_2_font_size);
        $data['footer_service_description_2_font_family'] = strip_tags($request->footer_service_description_2_font_family);
        $data['footer_service_description_2_color'] = strip_tags($request->footer_service_description_2_color);

        $data['footer_service_icon_3'] = strip_tags($request->footer_service_icon_3);
        $data['footer_service_description_3'] = strip_tags($request->footer_service_description_3);
        $data['footer_service_description_3_font_size'] = strip_tags($request->footer_service_description_3_font_size);
        $data['footer_service_description_3_font_family'] = strip_tags($request->footer_service_description_3_font_family);
        $data['footer_service_description_3_color'] = strip_tags($request->footer_service_description_3_color);

        // seo for home page
        $data['home_meta_title'] = strip_tags($request->home_meta_title);
        $data['home_meta_keywords'] = strip_tags($request->home_meta_keywords);
        $data['home_meta_description'] = strip_tags($request->home_meta_description);

        // google analytics
        $data['google_analytics_id'] = strip_tags($request->google_analytics_id);

        Configurations::createORUpdateConfig($data);

        Session::flash('success', __('configurations::lang.configuration-updated'));
        return redirect()->back();
    }

    /**
     * This function is used to update language
     * @param int $lang
     * @return Renderable
     */
    public function changeLanguage($lang)
    {
        Configurations::where('config', 'config_app_lang')->update(['value' => $lang]);
        Session::flash('success', __('configurations::lang.configuration-updated'));
        return redirect()->back();
    }

    /**
     * Handles the image upload and deletion process.
     *
     * @param \Illuminate\Http\Request $request The HTTP request object containing the file input.
     * @param string $fieldName The name of the input field for the image.
     * @param string $folder The folder where the image will be stored.
     *
     * @return string The path to the saved image or the existing image path from the configuration.
     */
    public function handleImage($request, $fieldName, $folder)
    {
        $imagePath = '';
        if ($request->hasFile($fieldName)) {
            $existingImage = getConfig($fieldName);
            if ($existingImage && file_exists(public_path('storage/' . $existingImage))) {
                unlink(public_path('storage/' . $existingImage));
            }
            $uploadedImage = $request->file($fieldName);
            $imagePath = saveImage($uploadedImage, $folder);
        } else {
            $imagePath = getConfig($fieldName) ?? '';
        }
        return $imagePath;
    }

    /**
     * Display the website name and logo configuration form.
     *
     * @method GET /admin/configurations/website-name-and-logo
     * @return \Illuminate\View\View
     */
    public function getWebsiteNameAndLogo()
    {
        $timezones = Timezone::Orderby('offset')->get();
        return view('configurations::sections.website-name-and-logo', compact('timezones'));
    }

    /**
     * Save the website name and logo configurations.
     *
     * @method POST /admin/configurations/website-name-and-logo/set
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function setWebsiteNameAndLogo(Request $request)
    {
        $data = $request->except('_token');

        $data['config_app_name'] = strip_tags($request->config_app_name);
        $data['config_app_timestamp'] = strip_tags($request->config_app_timestamp);

        $data['config_app_favicon_icon'] = $this->handleImage($request, 'config_app_favicon_icon', 'configuration');
        $data['website_front_logo'] = $this->handleImage($request, 'website_front_logo', 'configuration');
        $data['config_login_image'] = $this->handleImage($request, 'config_login_image', 'configuration');

        Configurations::createORUpdateConfig($data);

        Session::flash('success', 'Configuration updated successfully');
        return redirect()->back();
    }

    /**
     * Display the website banner configuration form.
     *
     * @method GET /admin/configurations/website-banner
     * @return \Illuminate\View\View
     */
    public function getWebsiteBanner()
    {
        return view('configurations::sections.website-banner');
    }

    /**
     * Save the website banner configurations.
     *
     * @method POST /admin/configurations/website-banner/set
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function setWebsiteBanner(Request $request)
    {
        $data = $request->except('_token');

        $data['banner_sub_title'] = strip_tags($request->banner_sub_title);
        $data['banner_en_sub_title'] = strip_tags($request->banner_en_sub_title);
        $data['banner_sub_title_position'] = strip_tags($request->banner_sub_title_position);
        $data['banner_sub_title_font_size'] = strip_tags($request->banner_sub_title_font_size);
        $data['banner_sub_title_color'] = strip_tags($request->banner_sub_title_color);
        $data['banner_sub_title_bg_color_apply'] = strip_tags($request->banner_sub_title_bg_color_apply);
        $data['banner_sub_title_bg_color'] = strip_tags($request->banner_sub_title_bg_color);
        $data['banner_sub_title_font_family'] = strip_tags($request->banner_sub_title_font_family);

        $data['banner_title'] = strip_tags($request->banner_title);
        $data['banner_en_title'] = strip_tags($request->banner_en_title);
        $data['banner_title_position'] = strip_tags($request->banner_title_position);
        $data['banner_title_font_size'] = strip_tags($request->banner_title_font_size);
        $data['banner_title_color'] = strip_tags($request->banner_title_color);
        $data['banner_title_font_family'] = strip_tags($request->banner_title_font_family);

        $data['banner_description'] = strip_tags($request->banner_description);
        $data['banner_en_description'] = strip_tags($request->banner_en_description);
        $data['banner_position'] = strip_tags($request->banner_position);
        $data['banner_description_font_size'] = strip_tags($request->banner_description_font_size);
        $data['banner_description_color'] = strip_tags($request->banner_description_color);
        $data['banner_description_font_family'] = strip_tags($request->banner_description_font_family);

        $data['banner_button'] = strip_tags($request->banner_button);
        $data['banner_en_button'] = strip_tags($request->banner_en_button);
        $data['banner_button_font_size'] = strip_tags($request->banner_button_font_size);
        $data['banner_button_color'] = strip_tags($request->banner_button_color);
        $data['banner_button_font_family'] = strip_tags($request->banner_button_font_family);
        $data['banner_button_position'] = strip_tags($request->banner_button_position);
        $data['banner_button_link'] = strip_tags($request->banner_button_link);

        $data['banner_image'] = $this->handleImage($request, 'banner_image', 'configuration');
        $data['banner_image_tablet'] = $this->handleImage($request, 'banner_image_tablet', 'configuration');
        $data['banner_image_mobile'] = $this->handleImage($request, 'banner_image_mobile', 'configuration');
        $data['secondary_banner_image'] = $this->handleImage($request, 'secondary_banner_image', 'configuration');

        Configurations::createORUpdateConfig($data);

        Session::flash('success', 'Configuration updated successfully');
        return redirect()->back();
    }


    /**
     *
     * @method GET /admin/configurations/website-our-services/
     * @return \Illuminate\View\View
     */
    public function getWebsiteOurServices()
    {
        return view('configurations::sections.website-our-services');
    }

    /**
     *
     * @method POST /admin/configurations/website-our-services/set
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function setWebsiteOurServices(Request $request)
    {
        $data = $request->except('_token');

        for ($i = 1; $i <= 4; $i++) {
            $data["service_{$i}_icon"] = strip_tags($request->input("service_{$i}_icon"));
            $data["service_{$i}_heading"] = strip_tags($request->input("service_{$i}_heading"));
            $data["service_{$i}_en_heading"] = strip_tags($request->input("service_{$i}_en_heading"));
            $data["service_{$i}_heading_font_size"] = strip_tags($request->input("service_{$i}_heading_font_size"));
            $data["service_{$i}_heading_font_family"] = strip_tags($request->input("service_{$i}_heading_font_family"));
            $data["service_{$i}_heading_color"] = strip_tags($request->input("service_{$i}_heading_color"));
            $data["service_{$i}_sub_heading"] = strip_tags($request->input("service_{$i}_sub_heading"));
            $data["service_{$i}_en_sub_heading"] = strip_tags($request->input("service_{$i}_en_sub_heading"));
            $data["service_{$i}_sub_heading_font_size"] = strip_tags($request->input("service_{$i}_sub_heading_font_size"));
            $data["service_{$i}_sub_heading_font_family"] = strip_tags($request->input("service_{$i}_sub_heading_font_family"));
            $data["service_{$i}_sub_heading_color"] = strip_tags($request->input("service_{$i}_sub_heading_color"));
        }

        Configurations::createORUpdateConfig($data);

        Session::flash('success', 'Configuration updated successfully');
        return redirect()->back();
    }

     /**
     *
     * @method GET /admin/configurations/website-product-section/
     * @return \Illuminate\View\View
     */
    public function getWebsiteProductSection()
    {
        return view('configurations::sections.website-product-section');
    }

    /**
     *
     * @method POST /admin/configurations/website-product-section/set
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function setWebsiteProductSection(Request $request)
    {
        $data = $request->except('_token');

        Configurations::createORUpdateConfig($data);

        Session::flash('success', 'Configuration updated successfully');
        return redirect()->back();
    }

    /**
     *
     * @method GET /admin/configurations/website-seo/
     * @return \Illuminate\View\View
     */
    public function getWebsiteSeo()
    {
        return view('configurations::sections.website-seo');
    }

    /**
     *
     * @method POST /admin/configurations/website-seo/set
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function setWebsiteSeo(Request $request)
    {
        $data = $request->except('_token');

        Configurations::createORUpdateConfig($data);

        Session::flash('success', 'Configuration updated successfully');
        return redirect()->back();
    }


    /**
     *
     * @method GET /admin/configurations/website-contact-details/
     * @return \Illuminate\View\View
     */
    public function getWebsiteContactDetails()
    {
        return view('configurations::sections.website-contact-details');
    }

    /**
     *
     * @method POST /admin/configurations/website-contact-details/set
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function setWebsiteContactDetails(Request $request)
    {
        $data = $request->except('_token');

        Configurations::createORUpdateConfig($data);

        Session::flash('success', 'Configuration updated successfully');
        return redirect()->back();
    }

    /**
     *
     * @method GET /admin/configurations/website-color/
     * @return \Illuminate\View\View
     */
    public function getWebsiteColor()
    {
        return view('configurations::sections.website-color');
    }

    /**
     *
     * @method POST /admin/configurations/website-color/set
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function setWebsiteColor(Request $request)
    {
        $data = $request->except('_token');

        Configurations::createORUpdateConfig($data);

        Session::flash('success', 'Configuration updated successfully');
        return redirect()->back();
    }
}
