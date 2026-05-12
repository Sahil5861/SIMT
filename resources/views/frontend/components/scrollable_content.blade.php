{{-- <section class= "py-4">
    <div class="container mb-3">
        <div>
            <h1>{{$title}}</h1>
        </div>
        <div class="text-content" style="overflow: auto; max-height:250px">
            {!! $seo_content !!}
        </div>

    </div>
</section> --}}

<style>
    .text-truncate-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    #seoContent p, #seoContent strong, #seoContent b, #seoContent span, #seoContent a , #seoContent li {
        white-space: unset !important;
    }
</style>
<section class="py-4">
    <div class="container mb-3">
        <div>
            <h1>{{$title}}</h1>
        </div>

        <div>
            <div id="seoContent" class="text-truncate-2">
                {!! $seo_content !!}
            </div>

            <span id="readMoreBtn" class="text-primary" style="cursor:pointer;">
                Read More
            </span>
        </div>
    </div>
</section>

<script>
    window.onload = function () {
        const content = document.getElementById('seoContent');
        const btn = document.getElementById('readMoreBtn');

        if (content.scrollHeight <= content.clientHeight) {
            btn.style.display = 'none';
        }
    };
</script>

<script>
    const btn = document.getElementById('readMoreBtn');
    const content = document.getElementById('seoContent');

    btn.addEventListener('click', function () {
        content.classList.toggle('text-truncate-2');

        if (content.classList.contains('text-truncate-2')) {
            btn.innerText = 'Read More';
        } else {
            btn.innerText = 'Read Less';
        }
    });
</script>