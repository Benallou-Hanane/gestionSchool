
    function openModal(){
  document.getElementById('modal').style.display='flex';
}

function closeModal(){
  document.getElementById('modal').style.display='none';
}



//////////////////////////la recherch 



function searchProspects() {
  const filters = {
    inscription: document.getElementById('filterInscription').value.toLowerCase(),
    nom: document.getElementById('filterNom').value.toLowerCase(),
    prenom: document.getElementById('filterPrenom').value.toLowerCase(),
    sexe: document.getElementById('filterSexe').value.toLowerCase(),
    dateNaissance: document.getElementById('filterDateNaissance').value,
    cin: document.getElementById('filterCIN').value.toLowerCase(),
    canal: document.getElementById('filterCanal').value.toLowerCase(),
    responsable: document.getElementById('filterResponsable').value.toLowerCase(),
    info1: document.getElementById('filterInfo1').value.toLowerCase(),
    info2: document.getElementById('filterInfo2').value.toLowerCase(),
    note: document.getElementById('filterNote').value.toLowerCase(),
    email: document.getElementById('filterEmail').value.toLowerCase(),
    tel: document.getElementById('filterTel').value.toLowerCase(),
    whatsapp: document.getElementById('filterWhatsapp').value.toLowerCase(),
    ville: document.getElementById('filterVille').value.toLowerCase(),
    adresse: document.getElementById('filterAdresse').value.toLowerCase()
  };

  const table = document.getElementById('prospectTable');
  const trs = table.getElementsByTagName('tr');

  for (let i = 1; i < trs.length; i++) {
    const tds = trs[i].getElementsByTagName('td');
    const values = [
      tds[0].textContent.toLowerCase(),
      tds[1].textContent.toLowerCase(),
      tds[2].textContent.toLowerCase(),
      tds[3].textContent.toLowerCase(),
      tds[4].textContent,
      tds[5].textContent.toLowerCase(),
      tds[6].textContent.toLowerCase(),
      tds[7].textContent.toLowerCase(),
      tds[8].textContent.toLowerCase(),
      tds[9].textContent.toLowerCase(),
      tds[10].textContent.toLowerCase(),
      tds[11].textContent.toLowerCase(),
      tds[12].textContent.toLowerCase(),
      tds[13].textContent.toLowerCase(),
      tds[14].textContent.toLowerCase(),
      tds[15].textContent.toLowerCase()
    ];

    let visible = true;
    let keys = Object.keys(filters);
    for(let j=0; j<keys.length; j++){
      if(filters[keys[j]] && !values[j].includes(filters[keys[j]])){
        visible = false;
        break;
      }
    }

    trs[i].style.display = visible ? '' : 'none';
  }
}

function resetSearch(){
  const inputs = document.querySelectorAll('.search-container input, .search-container select');
  inputs.forEach(inp => inp.value = '');
  searchProspects();
}
// les lien dans prospect

function showTab(e,id){
  e.preventDefault();

  document.querySelectorAll('.tab-box').forEach(el=>{
    el.classList.remove('active');
  });

  document.querySelectorAll('.tab-link').forEach(el=>{
    el.classList.remove('active');
  });

  document.getElementById(id).classList.add('active');
  e.currentTarget.classList.add('active');
}


/* suivi */
const tabs = document.querySelectorAll('.tab');
const cards = document.querySelectorAll('.card');

tabs.forEach(tab => {
    tab.addEventListener('click', function(e) {
        e.preventDefault();

        
        tabs.forEach(t => t.classList.remove('active'));
        this.classList.add('active');

        const status = this.dataset.status;

        
        cards.forEach(card => {
            if(card.dataset.status === status){
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });
});