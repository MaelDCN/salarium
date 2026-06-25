const taux = {
    'non-cadre': 0.22,
    'cadre': 0.25
}

let statut = 'non-cadre';
let periode = 'mensuel';

function brutToNet(brut, statut) {
    return brut * (1 - taux[statut]);
}

function netToBrut(net, statut) {
    return net / (1 - taux[statut]);
}

function updateDisplay(brut, net) {
    const tauxActuel = taux[statut];
    const cotisations = brut - net;
    const surAnMensuel = net * 12;
    const surAnAnnuel = net / 12;

    // mise à jour des inputs
    document.getElementById('input-brut').value = Math.round(brut);
    document.getElementById('input-net').value = Math.round(net);

    // mise à jour du result card
    document.getElementById('taux-affiche').textContent = Math.round(tauxActuel * 100);
    document.getElementById('cotisations-value').textContent = Math.round(cotisations) + ' €';
    document.getElementById('annuel-value').textContent = 
        Math.round(periode === 'mensuel' ? surAnMensuel : surAnAnnuel).toLocaleString('fr-FR') + ' €';
    document.getElementById('taux-desc').textContent = 
        'Statut ' + statut + ' — environ ' + Math.round(tauxActuel * 100) + ' % de cotisations salariales déduites du brut.';
    document.getElementById('label-annuel').textContent = 
        periode === 'annuel' ? 'Salaire net mensuel' : 'Sur 12 mois (net)';
}

document.getElementById('input-brut').addEventListener('input', function() {
    const brut = parseFloat(this.value);
    if (!isNaN(brut) && brut >= 0) {
        const net = brutToNet(brut, statut);
        updateDisplay(brut, net);
    }
});

document.getElementById('input-net').addEventListener('input', function() {
    const net = parseFloat(this.value);
    if (!isNaN(net) && net >= 0) {
        const brut = netToBrut(net, statut);
        updateDisplay(brut, net);
    }
});

document.querySelectorAll('.toggle-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        const valeur = this.textContent.toLowerCase().trim();

        if (valeur === 'non-cadre' || valeur === 'cadre') {
            statut = valeur;
        } else if (valeur === 'mensuel' || valeur === 'annuel') {
            periode = valeur;
        }

        // maj classe active
        this.closest('.toggle-group').querySelectorAll('.toggle-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');

        // recalcul avec le brut actuel
        const brut = parseFloat(document.getElementById('input-brut').value);
        const net = brutToNet(brut, statut);
        updateDisplay(brut, net);
    });
});

document.querySelector('.swap-btn').addEventListener('click', function() {
    const card = document.querySelector('.calculator-card');
    const fieldWrappers = card.querySelectorAll('.field-wrapper');
    const swapRow = card.querySelector('.swap-row');

    card.insertBefore(fieldWrappers[1], fieldWrappers[0]);
    card.insertBefore(swapRow, fieldWrappers[0]); // remet le bouton entre les deux
});


