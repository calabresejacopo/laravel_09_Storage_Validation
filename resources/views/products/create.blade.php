   <x-layout>
     <header>
        <div class="container mt-5 h-100 bg-danger">
            <div class="row justify-content-center">
                <div class="col-12 col-md-6 d-flex align-items-center justify-content-center">
                    <h1 class= "text-center">INSERISCI UN NUOVO PRODOTTO</h1>
                </div>
            </div>
        </div>
    </header>
    @if (session('message'))
    <div class="alert alert-success">
        {{ session('message') }}
    </div>
    @endif
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
   <div class="container mt-5 h-100">
        <div class="row justify-content-center">
            <div class="col-12 col-md-6 justify-content-center">
                <form class="border p-4 rounded-3 bg-dark" data-bs-theme="dark" action="{{ route('products.store') }}" 
                method="POST"
                enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3 text-center text-white">
                        <label for="name" class="form-label">Nome del prodotto</label>
                        <input name="name" type="text" value="{{ old('name') }}" class="form-control" id="name" aria-describedby="nameHelp">
                    </div>
                    <div class="mb-3 text-center text-white">
                        <label for="description" class="form-label">Descrizione del prodotto</label>
                        <textarea name="description" class="form-control" id="description" aria-describedby="descriptionHelp">{{ old('description') }}</textarea>
                    </div>
                    <div class="mb-3 text-center text-white">
                        <label for="price" class="form-label">Prezzo del prodotto</label>
                        <input name="price" type="text" value="{{ old('price') }}" class="form-control" id="price" aria-describedby="priceHelp"><span>€</span>
                    </div>
                    <div class="mb-3 text-center text-white">
                        <label for="img" class="form-label">Inserisci Immagine</label>
                        <input name="img" type="file" class="form-control" id="img" aria-describedby="imgHelp">
                    </div>
                        <button type="submit" class="btn btn-danger">Crea Prodotto</button>
                </form>
            </div>
        </div>
    </div>
</x-layout>