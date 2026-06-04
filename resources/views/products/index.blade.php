<x-layout>
    <header>
        <div class="container mt-5 h-100 bg-danger">
            <div class="row justify-content-center">
                <div class="col-12 col-md-6 d-flex align-items-center justify-content-center">
                    <h1 class= "text-center">I MIEI PRODOTTI</h1>
                </div>
            </div>
        </div>
    </header>

    <div class="container mt-5 h-100">
        <div class="row">
            @foreach ($products as $product)
            <div class="col-12 col-md-4 mb-4 d-flex justify-content-center">
                <div class="card" style="width: 18rem;">
                    <div class="card-body rounded-3 bg-danger" data-bs-theme="dark">
                        <h5 class="card-title">{{$product->name}}</h5>
                         <h6 class="card-subtitle mb-2 text-body-secondary">{{$product->price}}€</h6>
                         <p class="card-text">{{$product->description}}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</x-layout>