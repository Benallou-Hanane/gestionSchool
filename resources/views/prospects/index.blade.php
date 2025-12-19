<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Ajouter Prospect</title>

<link rel="stylesheet" href="{{ asset('prospects.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>
<body>

<button class="open-btn" onclick="openModal()">+ Ajouter</button>
<button class="open-btn" onclick="openModal()">Rapports</button>
<button class="open-btn" onclick="openModal()">Campagne Whatssap</button>
<button class="open-btn" onclick="openModal()">Importer depuis Excel</button>
<div class="top-menu">

  <a href="#" class="tab-link active" onclick="showTab(event,'prospects')">
    <i class="fa-solid fa-users"></i>
    <span>Prospects</span>
  </a>

  <a href="#" class="tab-link" onclick="showTab(event,'suivi')">
    <i class="fa-solid fa-list-check"></i>
    <span>Suivi</span>
  </a>

  <a href="#" class="tab-link" onclick="showTab(event,'rdv')">
    <i class="fa-solid fa-calendar-check"></i>
    <span>Rendez-vous</span>
  </a>

  <a href="#" class="tab-link" onclick="showTab(event,'echanges')">
    <i class="fa-solid fa-comments"></i>
    <span>Échanges</span>
  </a>

  <a href="#" class="tab-link" onclick="showTab(event,'historique')">
    <i class="fa-solid fa-clock-rotate-left"></i>
    <span>Historique</span>
  </a>

  <a href="#" class="tab-link" onclick="showTab(event,'stat')">
    <i class="fa-solid fa-chart-column"></i>
    <span>Statistique</span>
  </a>

  <a href="#" class="tab-link" onclick="showTab(event,'config')">
    <i class="fa-solid fa-gear"></i>
    <span>Configuration</span>
  </a>

</div>

<div class="tab-content">

  <div id="prospects" class="tab-box active">
  
    <h3>Form Prospects</h3>
    
<!-- RECHERCHE -->
<form>

      <div class="grid">

        <div>
          <label>Demande d’inscription pour *</label>
          <select>
            <option>Visiteur</option>
          </select>
        </div>

        <div>
          <label>Nom *</label>
          <input type="text" id="nom" placeholder="ex : Alaoui">
        </div>

        <div>
          <label>Prénom *</label>
          <input type="text" id="prenom" placeholder="ex : Ahmed">
        </div>

        <div>
          <label>Sexe *</label>
          <div class="radio">
            <label><input type="radio" name="sexe" checked> Masculin</label>
            <label><input type="radio" name="sexe"> Féminin</label>
          </div>
        </div>

        <div>
          <label>Date de naissance</label>
          <input type="date">
        </div>

        <div>
          <label>CIN</label>
          <input type="text" placeholder="ex : BK12111">
        </div>

        <div>
          <label>Canaux d’acquisition</label>
          <select>
            <option>Choisir un élément</option>
          </select>
        </div>

        <div>
          <label>Responsable</label>
          <select>
            <option>Miloud El Kamouny</option>
          </select>
        </div>

        <div>
          <label>Info suppls 1</label>
          <input type="text">
        </div>

        <div>
          <label>Info suppls 2</label>
          <input type="text">
        </div>

      </div>



    </form>
            <button class="btn-refresh">
          <i class="fa-solid fa-rotate"></i>
        </button>

        <button class="btn-search">
          <i class="fa-solid fa-magnifying-glass"></i> Chercher
        </button>
      </div>
  </div>

  <div id="suivi" class="tab-box">
    <x-suivi />

  </div>
  <!-- TABS STATUS -->
<div class="status-tabs">
    <a href="#" class="tab active" data-status="Nouveau">Nouveau</a>
    <a href="#" class="tab" data-status="Intéressé">Intéressé</a>
    <a href="#" class="tab" data-status="En cours d'inscription">En cours d'inscription</a>
</div>  

   <!-- FILTER -->
  <div class="filter-box">
    <form method="GET">

      <div class="filter-grid">
        <input type="text" name="nom" placeholder="Nom ex : Alaoui">
        <input type="text" name="prenom" placeholder="Prénom ex : Ahmed">
        <input type="text" name="telephone" placeholder="Téléphone">

        <select name="commercial">
          <option>Choisir un commercial</option>
        </select>

        <select name="source">
          <option>Choisir une source</option>
        </select>

        <input type="date" name="date_debut">
        <input type="date" name="date_fin">

        <select name="filtre">
          <option>Filtre spécifique</option>
        </select>

        <button class="btn-refresh">
          <i class="fa-solid fa-rotate"></i>
        </button>

        <button class="btn-search">
          <i class="fa-solid fa-magnifying-glass"></i> Chercher
        </button>
      </div>

    </form>
  </div>


  <!-- affichage  -->
   <h2>Liste des prospects</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Demande</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Sexe</th>
            <th>Date naissance</th>
            <th>CIN</th>
            <th>Canal</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>Ville</th>
        </tr>
    </thead>
    <tbody>
        @foreach($prospects as $p)
        <tr>
            <td>{{ $p->id }}</td>
            <td>{{ $p->demande }}</td>
            <td>{{ $p->nom }}</td>
            <td>{{ $p->prenom }}</td>
            <td>{{ $p->sexe }}</td>
            <td>{{ $p->date_naissance }}</td>
            <td>{{ $p->cin }}</td>
            <td>{{ $p->canal }}</td>
            <td>{{ $p->email }}</td>
            <td>{{ $p->tel }}</td>
            <td>{{ $p->ville }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

    <!-- EMPTY RESULT -->
  <div class="empty">
    <i class="fa-regular fa-circle-info"></i>
    Aucun élément n’a été trouvé.
  </div>
  </div>

  <div id="rdv" class="tab-box">
    <h3>Form Rendez-vous</h3>
  </div>

  <div id="echanges" class="tab-box">
    <h3>Form Échanges</h3>
  </div>

  <div id="historique" class="tab-box">
    <h3>Historique</h3>
  </div>

  <div id="stat" class="tab-box">
    <h3>Statistique</h3>
  </div>

  <div id="config" class="tab-box">
    <h3>Configuration</h3>
  </div>

</div>

<!-- Ajouter -->

<div class="modal" id="modal">
  <div class="modal-box">

    <!-- HEADER -->
    <div class="modal-header">
      <h3>Ajouter un prospect</h3>
      <span onclick="closeModal()">✕</span>
    </div>

    <!-- FORM -->
    <form action="{{ route('prospects.store') }}" method="POST" onsubmit="return validateForm()">
    @csrf


      <div class="grid">

        <div>
          <label>Demande d’inscription pour *</label>
            <select name="demande">
              <option value="Visiteur">Visiteur</option>
              <option value="Demande en ligne">Demande en ligne</option>
              <option value="Prospect Whatsapp">Prospect Whatsapp</option>
              <option value="Google Sheet">Google Sheet</option>
            </select>
        </div>

        <div>
          <label>Nom *</label>
          <input type="text" name="nom" id="nom" placeholder="ex : Alaoui">
        </div>

        <div>
          <label>Prénom *</label>
          <input type="text" name="prenom" id="prenom" placeholder="ex : Ahmed">

        </div>

        <div>
          <label>Sexe *</label>
            <div class="radio">
              <label><input type="radio" name="sexe" value="Masculin" checked> Masculin</label>
              <label><input type="radio" name="sexe" value="Feminin"> Féminin</label>
            </div>
        </div>

        <div>
          <label>Date de naissance</label>
          <input type="date" name="date_naissance">
        </div>

        <div>
          <label>CIN</label>
          <input type="text" name="cin" placeholder="ex : BK12111">

        </div>

        <div>
          <label>Canaux d’acquisition</label>
            <select name="canal">
              <option value="">Choisir un élément</option>
              <option value="Flayer">Flayer</option>
              <option value="Reseaux sociaux">Reseaux sociaux</option>
              <option value="Centre appel">Centre appel</option>
              <option value="BAO">BAO</option>
              <option value="Bouche a oreille">Bouche a oreille</option>
            </select>
        </div>

        <div>
          <label>Responsable</label>
            <select name="responsable">
              <option value="Miloud El Kamouny">Miloud El Kamouny</option>
            </select>
        </div>

        <div>
          <label>Info suppls 1</label>
          <input type="text" name="info1">
        </div>

        <div>
          <label>Info suppls 2</label>
          <input type="text" name="info2">
        </div>

      </div>

      <label>Note</label>
      <textarea name="note"></textarea>

      <!-- CONTACT -->
      <h4>Contact</h4>
      <div class="grid">

        <div>
          <label>Email</label>
          <input type="text" name="email" placeholder="email">
        </div>

        <div>
          <label>Téléphone</label>
          <input type="text" name="tel" placeholder="+212">
        </div>

        <div>
          <label>Whatsapp</label>
          <input type="text" name="whatsapp" placeholder="whatsapp">
        </div>

        <div>
          <label>Ville</label>
          <input type="text" name="ville" placeholder="ville">
        </div>

        <div>
          <label>Adresse</label>
          <input type="text" name="adresse" placeholder="adresse">

        </div>

      </div>

      <!-- ACTIONS -->
      <div class="actions">
        <button type="button" onclick="closeModal()">Fermer</button>
        <button type="submit" class="save">Enregistrer</button>
      </div>

    </form>
  </div>
</div>

<script src="{{asset('prospects.js') }}"></script>
</body>
</html>
