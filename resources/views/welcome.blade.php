<x-layout>
    <header>
        <div class="container mt-5 h-100 bg-danger">
            <div class="row justify-content-center">
                <div class="col-12 col-md-6 d-flex align-items-center justify-content-center">
                    <h1 class= "text-center">HOMEPAGE</h1>
                </div>
            </div>
        </div>
    </header>
    <div class="container mt-5 h-100">
        <div class="row justify-content-center">
            <div class="col-12 col-md-6 justify-content-center">
                <form class="border p-4 rounded-3 bg-dark" data-bs-theme="dark" action="{{ route('products.create') }}" method="POST">
                    @csrf
                    <div class="mb-3 text-center text-white">
                        <label for="name" class="form-label">Nome del prodotto</label>
                        <input name="name" type="text" class="form-control" id="name" aria-describedby="nameHelp">
                    </div>
                    <div class="mb-3 text-center text-white">
                        <label for="description" class="form-label">Descrizione del prodotto</label>
                        <textarea name="description" class="form-control" id="description" aria-describedby="descriptionHelp"></textarea>
                    </div>
                    <div class="mb-3 text-center text-white">
                        <label for="price" class="form-label">Prezzo del prodotto</label>
                        <input name="price" type="text" class="form-control" id="price" aria-describedby="priceHelp"><span>€</span>
                    </div>
                        <button type="submit" class="btn btn-danger">Crea Prodotto</button>
                </form>
            </div>
        </div>
    </div>
    
</x-layout>