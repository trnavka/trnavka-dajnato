{{-- Numeric date: the site locale is en_US, so month names would come out in English --}}
<p class="text-muted">
    <time datetime="{{ get_post_time('c', true) }}">{{ get_the_date('j. n. Y') }}</time>
</p>
