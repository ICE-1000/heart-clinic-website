{{--
    3D page-turning PDF flipbook (DearFlip viewer, same as on the original site).
    Viewer files: public/vendor/dflip (GPL-2.0-or-later).
--}}
@php
    $dl = isset($s['download_id'])
        ? \App\Models\Download::find($s['download_id'])
        : \App\Models\Download::where('wp_id', $s['download_wp_id'] ?? 0)->first();
    $bookId = 'nh_book_'.($dl?->id ?? 0).'_'.preg_replace('/\W/', '', $id);
    $bookOptions = $dl ? [
        'source' => $dl->fileUrl(),
        'outline' => [],
        'autoEnableOutline' => 'false',
        'autoEnableThumbnail' => 'false',
        'overwritePDFOutline' => 'false',
        'direction' => '1',
        'pageSize' => '0',
    ] : [];
@endphp
@if($dl && $dl->file_path)
    <div class="nh-flipbook">
        <div class="_df_book df-lite" id="{{ $bookId }}" data-title="{{ $dl->slug }}"
             @if($dl->image) thumb="{{ nh_media($dl->image) }}" @endif></div>
        <script>
            window.option_{{ $bookId }} = {!! json_encode($bookOptions, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!};
            if (window.DFLIP && window.DFLIP.parseBooks) { window.DFLIP.parseBooks(); }
        </script>
        <noscript><p><a href="{{ $dl->fileUrl() }}">Open the PDF</a></p></noscript>
    </div>

    @once
        @push('styles')
            <link rel="stylesheet" href="{{ asset('vendor/dflip/css/dflip.min.css') }}">
            <link rel="stylesheet" href="{{ asset('vendor/dflip/css/themify-icons.min.css') }}">
        @endpush
        @push('scripts')
            <script>
                window.dFlipLocation = @json(asset('vendor/dflip').'/');
                window.dFlipWPGlobal = {
                    text: {
                        toggleSound: 'Turn on/off Sound', toggleThumbnails: 'Toggle Thumbnails', toggleOutline: 'Toggle Outline/Bookmark',
                        previousPage: 'Previous Page', nextPage: 'Next Page', toggleFullscreen: 'Toggle Fullscreen',
                        zoomIn: 'Zoom In', zoomOut: 'Zoom Out', toggleHelp: 'Toggle Help',
                        singlePageMode: 'Single Page Mode', doublePageMode: 'Double Page Mode', downloadPDFFile: 'Download PDF File',
                        gotoFirstPage: 'Goto First Page', gotoLastPage: 'Goto Last Page', share: 'Share',
                        mailSubject: 'I wanted you to see this FlipBook', mailBody: 'Check out this site @{{url}}', loading: 'Loading '
                    },
                    viewerType: 'flipbook', moreControls: 'download,pageMode,startPage,endPage,sound', hideControls: '',
                    scrollWheel: 'false', backgroundColor: '#777', backgroundImage: '', height: 'auto',
                    paddingLeft: '20', paddingRight: '20', controlsPosition: 'bottom', duration: 800,
                    soundEnable: 'true', enableDownload: 'true', showSearchControl: 'false', showPrintControl: 'false',
                    enableAnnotation: false, enableAnalytics: 'false', webgl: 'true', hard: 'none',
                    maxTextureSize: '1600', rangeChunkSize: '524288', zoomRatio: 1.5, stiffness: 3,
                    pageMode: '0', singlePageMode: '0', pageSize: '0',
                    autoPlay: 'false', autoPlayDuration: 5000, autoPlayStart: 'false', linkTarget: '2', sharePrefix: 'flipbook-'
                };
            </script>
            <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
            <script src="{{ asset('vendor/dflip/js/dflip.min.js') }}"></script>
        @endpush
    @endonce
@endif
