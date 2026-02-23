<div class="bg-light p-3 h-100">
    <h5>Sidebar</h5>

    <ul class="list-group">
        <li class="list-group-item">
            <a href="{{ route('home') }}" class="nav-link">Accueil</a>
        </li>

        <li class="list-group-item">
            <a href="{{ route('products.index') }}" class="nav-link">Produits</a>
        </li>
        <li class="list-group-item">
            <a href="{{ route('about') }}" class="nav-link">À propos</a>
        </li>
        <li class="list-group-item">
            <a href="{{ route('contact') }}" class="nav-link">Contact</a>
        </li>
    </ul>
</div>
