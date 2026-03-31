    <section class="product-tabs section-padding position-relative mt-30">
        <div class="container">
            <div class="section-title style-2 wow animate__animated animate__fadeIn">
                <h3>Popular Products</h3>
                <ul class="nav nav-tabs links" id="myTab" role="tablist">
                    {{-- <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="nav-tab-one" data-bs-toggle="tab"
                                data-bs-target="#tab-one" type="button" role="tab" aria-controls="tab-one"
                                aria-selected="true">All</button>
                        </li> --}}
                    @foreach ($popularCategories as $category)
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ $loop->first ? 'first-category-tab' : '' }}" id="nav-tab-two"
                                data-bs-toggle="tab" data-bs-target="#tab-{{ $category->id }}" type="button"
                                role="tab" aria-controls="tab-{{ $category->id }}"
                                aria-selected="false">{{ $category->name }}</button>
                        </li>
                    @endforeach
                </ul>
            </div>
            <!--End nav-tabs-->
            <div class="tab-content wow animate__animated animate__fadeIn" id="myTabContent">
                @foreach ($popularProducts as $key => $popularProduct)
                    <div class="tab-pane fade" id="tab-{{ $key }}" role="tabpanel"
                        aria-labelledby="tab-one">
                        <div class="row product-grid-4">
                            @foreach ($popularProduct as $product)
                                    <x-frontend.product-card :product="$product"
                                        class="col-6 col-md-4 col-lg-3 col-xl-3 col-xxl-2" />
                            @endforeach
                        </div>
                        <!--end product card-->

                    </div>
                    <!--End product-grid-4-->
                @endforeach
            </div>
            <!--En tab-->
        </div>
        <!--End tab-content-->
        </div>
    </section>

    @push('scripts')
        <script>
            $(function() {
                $('.first-category-tab').click();
            })
        </script>
    @endpush
