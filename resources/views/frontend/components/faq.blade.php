<section class="faq-section my-4">
    <div class="container">

        <div>
            <h2>FAQs</h2>
        </div>

        <div class="accordion-section " style="max-height: 250px; overflow-y:auto; overflow-x:hidden;">
            <div class="row">
                @foreach ($faqs as $key => $faq)
                <div class="col-md-11 col-sm-11 mb-3">
                    <div class="accordion-item">
                        <div class="accordion-header btn-primary_2 text-light">
                            <strong>{{ $faq->question }}</strong>
                            <i class="bi bi-chevron-double-right"></i>
                        </div>
                        <div class="accordion-content">
                            {!! $faq->answer !!}
                        </div>
                    </div>
                </div>                
                @endforeach
            </div>
        </div>

    </div>
</section>

<script>
    document.querySelectorAll('.accordion-header').forEach(header => {
        header.addEventListener('click', function() {
            const item = this.parentElement;
            const isActive = item.classList.contains('active');

            document.querySelectorAll('.accordion-item').forEach(el => el.classList.remove('active'));

            if (!isActive) {
                item.classList.add('active');
            }
        });
    });
</script>