@php
    $slug = $s['category'] ?? null;
    $q = \App\Models\Download::published()->where('display', 'download');
    if ($slug) {
        $q->whereHas('categories', fn ($c) => $c->where('slug', $slug));
    }
    $term = request('q_'.$id);
    if ($term) {
        $q->where(fn ($w) => $w->where('title', 'like', "%{$term}%")->orWhere('description', 'like', "%{$term}%"));
    }
    $order = request('o_'.$id, 'date');
    match ($order) {
        'title' => $q->orderBy('title'),
        'downloads' => $q->orderByDesc('download_count'),
        default => $q->latest(),
    };
    $items = $q->paginate(12, ['*'], 'p_'.$id)->withQueryString();
@endphp
<div class="nh-downloads">
    @if($s['search'] ?? true)
        <form method="get" class="nh-downloads__toolbar">
            <input type="search" name="q_{{ $id }}" value="{{ $term }}" placeholder="Search keyword…" aria-label="Search downloads">
            <select name="o_{{ $id }}" aria-label="Order by">
                <option value="date" @selected($order === 'date')>Newest first</option>
                <option value="title" @selected($order === 'title')>Title</option>
                <option value="downloads" @selected($order === 'downloads')>Most downloaded</option>
            </select>
            <button type="submit">Apply filter</button>
        </form>
    @endif
    <div class="nh-downloads__grid" style="--cols: {{ $s['columns'] ?? 4 }}">
        @forelse($items as $dl)
            <div class="nh-download-card">
                <div class="nh-download-card__body">
                    <span class="nh-download-card__icon" aria-hidden="true"><i class="fas {{ $dl->extension() === 'pdf' ? 'fa-file-pdf' : 'fa-file-alt' }}"></i></span>
                    <div>
                        <strong class="nh-download-card__title">{{ $dl->title }}</strong>
                        @if($dl->description)<div class="nh-download-card__desc">{!! $dl->description !!}</div>@endif
                        @if($dl->file_path)<a class="nh-download-card__btn" href="{{ route('downloads.file', $dl->slug) }}" rel="nofollow">Download</a>@endif
                    </div>
                </div>
                <div class="nh-download-card__footer">
                    <span>{{ $dl->sizeLabel() }}</span>
                    <span>{{ number_format($dl->download_count) }} {{ \Illuminate\Support\Str::plural('download', $dl->download_count) }}</span>
                </div>
            </div>
        @empty
            <p class="nh-downloads__empty">No documents have been published here yet.</p>
        @endforelse
    </div>
    @if($items->hasPages())<div class="nh-downloads__pages">{{ $items->links() }}</div>@endif
</div>
