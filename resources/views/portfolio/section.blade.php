<section class="food_section layout_padding-bottom">
    <div class="container">
        <div class="heading_container heading_center">
            <h2>Portfolio</h2>
        </div>

        <div class="filters-content">
            <div class="row grid">
                @foreach($portfolios as $item)
                    <div class="col-sm-6 col-lg-4 all {{ $item->category }}">
                        <div class="box">
                            <div class="img-box">
                                <img src="{{ asset('storage/'.$item->image) }}" alt="{{ $item->title }}">
                            </div>
                            <div class="detail-box">
                                <div class="options">
                                    <h6><a href="{{ $item->link }}">View</a></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="btn-box">
            <a href="{{ route('portfolio.main') }}">View More</a>
        </div>
    </div>
</section>
