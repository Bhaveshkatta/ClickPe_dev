
@include('users/header')
<div class="container-fluid">
          <div class="card bg-light-info shadow-none position-relative overflow-hidden">
            <div class="card-body px-4 py-3">
              <div class="row align-items-center">
                <div class="col-9">
                  <h4 class="fw-semibold mb-8">Product List</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item"><a class="text-muted" href="index.html">Dashboard</a></li>
                      <li class="breadcrumb-item" aria-current="page">Product List</li>
                    </ol>
                  </nav>
                </div>
                <div class="col-3">
                  <div class="text-center mb-n5">  
                    <img src="{{url('assets')}}/dist/images/breadcrumb/ChatBc.png" alt="" class="img-fluid mb-n4">
                  </div>
                </div>
              </div>
            </div>
          </div>
            <section>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <h5>Product List</h5>
                                <div class="row">
                                    @foreach($products as $product)
                                        <div class="col-md-4 mb-4"> 
                                            <div class="card" style="width: 100%;">
                                                <img src="{{ asset($product->image) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 180px; object-fit: cover;">
                                                <div class="card-body">
                                                    <h5 class="card-title">{{ $product->name }}</h5>
                                                    <h5 class="card-title">Price: {{ $product->price }}</h5>
                                                        @php
                                                        $words = explode(' ', $product->description);
                                                        $limitedDescription = implode(' ', array_slice($words, 0, 10));
                                                    @endphp
                                                <p class="card-text">{{ $limitedDescription }}</p>

                                                    <a href="{{ route('product.buy', $product->id) }}" class="btn btn-primary">BUY NOW</a> 
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
@include('users/footer')