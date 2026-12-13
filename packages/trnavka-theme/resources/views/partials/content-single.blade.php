{{-- Same frame as the Daj na to campaign detail (partials.content-single-campaign) --}}
<article @php(post_class('bg-white'))>
    <div class="detail-page">
        <div class="container-fluid">
            {{-- The public homepage is trnavka.sk, not this site's home_url() (new.trnavka.sk) --}}
            <a class="back-btn" href="https://trnavka.sk/"><span>&larr;</span>späť na úvod</a>

            <h1>{!! $title !!}</h1>

            @include('partials.entry-meta')

            @php(the_content())

            {!! wp_link_pages(['echo' => 0, 'before' => '<nav class="page-nav"><p>Strany: ', 'after' => '</p></nav>']) !!}
        </div>
    </div>
</article>
