@props(['titolo,'artista,'anno','colore'])
<div class="col-md-4 mb-4">
    <div class="card text-white {{ $colore }} shadow-sm">
  <img src="..." class="card-img-top" alt="...">
  <div class="card-body">
    <h5 class="card-title">{{$title}}</h5>
    <p class="card-text">Autore:{{ $artista }}</p>

    <p class="card-text text-end"><small>Anno: {{ $anno }}</small></p>
  </div>
</div></div>