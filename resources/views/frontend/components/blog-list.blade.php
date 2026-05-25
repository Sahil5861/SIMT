<div class="row">                    
    @if ($blogs->isNotEmpty())                                        
        @foreach ($blogs as $blog)                          
        <div class="col-lg-4 p-2">
            <a href="{{ route('blogs.details', $blog->seo_url) }}" class="text-decoration-none">
                
                <div class="card blog-card shadow-sm border-0" style="border-radius: 0;">
                    
                    <div class="card-body">
                        
                        <!-- Date Badge (Optional - Top Right) -->
                        <div class="blog-date-badge">
                            {{ $blog->created_at->format('d') }}
                            <span>{{ $blog->created_at->format('M Y') }}</span>
                        </div>
                        
                        <div style="padding-right: 100px">
                            <h4 class="blog-title">
                                {{ $blog->blog_title }}
                            </h4>                                    
                            <p class="blog-desc">
                                {!! Str::limit(strip_tags($blog->meta_description), 150) !!}
                            </p>
                        </div>
                        
                        <a href="{{ route('blogs.details', $blog->seo_url) }}" class="color-primary">Read More  <i class="fa fa-arrow-right "></i></a href="">
                    </div>
                    <div class="blog-image-wrapper">
                        <img src="{{ $blog->image }}" class="img-fluid w-100" alt="blog image">
                    </div>
                </div>

            </a>                                
        </div>
        @endforeach
    @endif                                        
</div>

<div class="d-flex justify-content-center mt-4">
                    
    {{ $blogs->links('frontend.components.custom-pagination') }}
</div>