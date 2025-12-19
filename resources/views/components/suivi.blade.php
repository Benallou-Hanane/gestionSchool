<h3>Form Suivi</h3> 
<div class="cards">
    <div class="card blue">
      <h2>{{ $nouveau ?? 0 }}</h2>
      <p>Nouveau</p>
    </div>

    <div class="card purple">
      <h2>{{ $interesse ?? 0 }}</h2>
      <p>Intéressé</p>
    </div>

    <div class="card pink">
      <h2>{{ $enCours ?? 0 }}</h2>
      <p>En cours d'inscription</p>
    </div>
</div>
