const input = document.querySelector('input[name="lien"]');
const radios = document.querySelectorAll('input[name="type"]');

if (input) {
    input.addEventListener('input', function() {
        const query = input.value.trim();
        const selectedType = getSelectedType();
        if (query.length > 2 && selectedType) { 
            rechercheLien(query, selectedType);
        }
    });
}

function getSelectedType() {
    for (const radio of radios) {
        if (radio.checked) {
            return radio.value;
        }
    }
    return null;
}

function rechercheLien(query, type) {
    fetch(`/recherche/${encodeURIComponent(query)}/${type}`)
        .then(response => response.json())
        .then(data => {
            console.log('Search results:', data);
            afficherRes(data);
        })
        .catch(error => console.error('Error:', error));
}

function afficherRes(results) {
    let resultsDiv = document.querySelector('.search-results');
    if (!resultsDiv) {
        resultsDiv = document.createElement('div');
        resultsDiv.className = 'search-results';
        input.parentNode.parentNode.appendChild(resultsDiv); // append to fieldset
    }
    resultsDiv.innerHTML = '';
    results.forEach(result => {
        const item = document.createElement('div');
        const imgSrc = result.cover_small || result.picture_small || result.album?.cover_small || '';
        if (imgSrc) {
            const img = document.createElement('img');
            img.src = imgSrc;
            img.style.width = '50px';
            img.style.height = '50px';
            img.style.objectFit = 'cover';
            item.appendChild(img);
        }
        const text = document.createElement('div');
        text.className = 'text';
        text.textContent = result.title || result.name ;
        item.appendChild(text);
        if(result.type==="track" || result.type==="album"){
            const span = document.createElement('span');
            span.textContent = `by ${result.artist.name}`;
            text.appendChild(span);
        }
        item.addEventListener('click', () => {
            input.value = result.link ;
            resultsDiv.innerHTML = '';
        });
        resultsDiv.appendChild(item);
    });
}