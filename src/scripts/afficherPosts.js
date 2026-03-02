
const loadMoreBtn = document.getElementById('loadMoreBtn');
const feedContainer = document.querySelector('.feed');

loadMoreBtn.addEventListener('click', () => {
    fetch('/chargerPosts') 
        .then(response => response.text())
        .then(html => {
            if(html.trim() === "Aucun post à charger") {
                loadMoreBtn.style.display = 'none';
                feedContainer.insertAdjacentHTML('beforeend', '<p>Aucun post à charger</p>');
            } else {
                feedContainer.insertAdjacentHTML('beforeend', html);
            }
        });
});

