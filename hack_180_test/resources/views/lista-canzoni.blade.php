<x-app-layout>
    <div class="row">

    
        @foreach($canzoni as $canzone)


        <x-card:titolo=$Canzone->titolo:artista="$canzone->artista":anno=
            "$canzone->anno"colore="bg-primary"/>


        @endforeach</div>
</x-app-layout>