<x-suivi />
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
