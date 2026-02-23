<nav class="navbar navbar-dark bg-dark px-3">
    <a class="navbar-brand text-white" href="#">TP Laravel</a>

    <div class="d-flex gap-2">
        <a href="{{ route('home') }}" class="text-white me-3 nav-link">Accueil</a>
        <a href="{{ route('products.index') }}" class="text-white me-3 nav-link">Produits</a>
        <a href="{{ route('about') }}" class="text-white me-3 nav-link">À propos</a>
        <a href="{{ route('contact') }}" class="text-white me-3 nav-link">Contact</a>
    </div>
</nav>
