@forelse($comments as $comment)
    <div class="comment">
        <strong>{{ $comment->name }}</strong>
        <span>({{ $comment->created_at->format('d M, Y') }})</span>
        <p><strong>Subject:</strong> {{ ucfirst($comment->subject) }}</p>
        <p>{{ $comment->message }}</p>
        <hr>
    </div>
@empty
    <p>{{ __('frontend.comments_yet') }}</p>
@endforelse

<!-- Pagination -->
@if ($comments->hasPages())
    <div class="pagination-buttons mt-3">
        <ul class="pagination">
            @if ($comments->onFirstPage())
                <li class="page-item disabled"><span class="page-link">«</span></li>
            @else
                <li class="page-item"><a class="page-link load-comments" href="{{ $comments->previousPageUrl() }}"
                        data-url="{{ $comments->previousPageUrl() }}">«</a></li>
            @endif

            @for ($i = 1; $i <= $comments->lastPage(); $i++)
                <li class="page-item {{ $comments->currentPage() == $i ? 'active' : '' }}">
                    <a class="page-link load-comments" href="{{ $comments->url($i) }}"
                        data-url="{{ $comments->url($i) }}">{{ $i }}</a>
                </li>
            @endfor

            @if ($comments->hasMorePages())
                <li class="page-item"><a class="page-link load-comments" href="{{ $comments->nextPageUrl() }}"
                        data-url="{{ $comments->nextPageUrl() }}">»</a></li>
            @else
                <li class="page-item disabled"><span class="page-link">»</span></li>
            @endif
        </ul>
    </div>
@endif
