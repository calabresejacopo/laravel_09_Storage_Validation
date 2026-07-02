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
                <x-card
                    :product="$product"
                />
            </div>
            @endforeach
        </div>
    </div>
</x-layout>