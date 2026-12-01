@php
    $posts = \App\Models\Post::published()->with('author')->latest('published_at')->take($s['count'] ?? 6)->get();
    $col = 12 / max(1, min(12, (int) ($s['columns'] ?? 4))) ;
    $meta = $s['meta'] ?? ['author', 'date'];
@endphp
<div class="nhx-wid-con">
    <div id="post-items--{{ $id }}" class="nhx-row post-items nhx-blog-post-masonry-inactive">
        @forelse($posts as $post)
            <div class="post-item nhx-col-{{ (int) ($s['columns'] ?? 4) }}">
                <div class="nhk-post-image-card">
                    @if($post->featured_image)
                        <div class="nhk-entry-header">
                            <a href="{{ $post->url() }}" class="nhk-entry-thumb"><img decoding="async" src="{{ nh_media($post->featured_image) }}" alt="{{ $post->title }}"></a>
                        </div>
                    @endif
                    <div class="nhk-post-body">
                        <div class="post-meta-list">
                            @if(in_array('author', $meta) && $post->author)
                                <span class="meta-author"><i aria-hidden="true" class="icon icon-user"></i> <span class="author-name">{{ $post->author->getFilamentName() }}</span></span>
                            @endif
                            @if(in_array('date', $meta))
                                <span class="meta-date"><i aria-hidden="true" class="icon icon-calendar3"></i> <span class="meta-date-text">{{ $post->published_at?->format('F j, Y') }}</span></span>
                            @endif
                        </div>
                        <h2 class="entry-title"><a href="{{ $post->url() }}">{{ \Illuminate\Support\Str::words($post->title, $s['title_words'] ?? 5, '…') }}</a></h2>
                        <p>{{ $post->summary($s['excerpt_words'] ?? 25) }}</p>
                        <div class="btn-wraper">
                            <a class="nhk-btn whitespace--normal" href="{{ $post->url() }}">{{ $s['button_text'] ?? 'Learn More' }} <i aria-hidden="true" class="fas fa-plus"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <p>No news yet.</p>
        @endforelse
    </div>
</div>
