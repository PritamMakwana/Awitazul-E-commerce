<?php

namespace App\Helpers;

class SeoHelper
{
    protected $meta = [
        'title' => '',
        'description' => '',
        'keywords' => '',
    ];

    public function __construct()
    {
        $this->meta['title'] = config('seo.default_title');
        $this->meta['description'] = config('seo.default_description');
        $this->meta['keywords'] = config('seo.default_keywords');
    }

    public function setTitle($title)
    {
        $this->meta['title'] = $title;
        return $this;
    }

    public function setDescription($description)
    {
        $this->meta['description'] = $description;
        return $this;
    }

    public function setKeywords($keywords)
    {
        $this->meta['keywords'] = $keywords;
        return $this;
    }

    public function render()
    {
        return view('frontend::layouts.seo-meta', ['meta' => $this->meta])->render();
    }
}
