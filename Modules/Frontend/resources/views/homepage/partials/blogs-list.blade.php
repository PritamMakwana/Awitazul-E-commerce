@foreach ($blogs as $blog)
    <div class="cbp-item {{ $blog->categories->pluck('name')->implode(',') }}">
        <a href="{{ route('blog.details', $blog->slug) }}">
            <div class="cbp-caption-defaultWrap  owl-theme sync-portfolio-carousel owl-carousel">
                <div class="item">
                    <img src="{{ $blog->featured_image }}" alt="{{ getTranslated($blog, 'title') ?? '' }}"
                        style="height: 350px;width:350px;">
                </div>
            </div>
            <div class="row">
                <div class="col-12 text-start">
                    <div class="cbp-l-grid-blog-title"
                        style="  word-break: break-word !important;overflow-wrap: break-word  !important;white-space: normal !important;">
                        <a href="{{ route('blog.details', $blog->slug) }}" target="_blank"
                            class="portfolio-title">{{ Str::limit(strip_tags(getTranslated($blog, 'title') ?? ''), 30) }}</a>
                    </div>
                </div>

            </div>
        </a>
    </div>
@endforeach
