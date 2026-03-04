

const loadMoreBtn = document.getElementById('loadMoreBtn');
const feedContainer = document.querySelector('.feed');
if (!loadMoreBtn) console.warn('[afficherPosts] loadMoreBtn not found');
if (!feedContainer) console.warn('[afficherPosts] feedContainer not found');

// création d'un article DOM à partir d'une publication
function escapeHtml(str) {
    if (typeof str !== 'string') return '';
    return str
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function renderPublication(pub) {
    const art = document.createElement('article');
    art.className = 'posts';
    art.id = pub.id_publication;

    art.innerHTML = `
        <div>
            <a href="/profil/${escapeHtml(pub.pseudo)}">
                <img src="/img/${escapeHtml(pub.pseudo)}" alt="profile picture" class="photoProfilPublication">
                <h3>${escapeHtml(pub.pseudo)}</h3>
            </a>
        </div>
        <h4>${escapeHtml(pub.contenu)}</h4>
        <a class="lienPublicationDeezer" target="_blank" href="${escapeHtml(pub.lien || '')}">Link</a>
        <div class="likeCommentaire">
            <div class="contenaire">
                <button class="like">
                    <i class="${pub.like ? 'fa-solid fa-heart' : 'fa-regular fa-heart'}"></i>
                </button>
                <p>${pub.nbLike}</p>
            </div>
            <div class="contenaire">
                <button class="btCommenter"><i class="fa-regular fa-comment"></i></button>
                <p>${pub.nbCommentaire}</p>
            </div>
            <button class="btSignaler" data-post-id="${pub.id_publication}">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </button>
            <p class="date">${window.timeAgoEnglish(escapeHtml(pub.date_publication))}</p>
        </div>
        <output id="output"></output>

    `;
    return art;
}

if (loadMoreBtn) {
    loadMoreBtn.addEventListener('click', () => {
        fetch('/chargerPosts')
            .then(async response => {
                const text = await response.text();
                let data;
                try {
                    data = JSON.parse(text);
                } catch (e) {
                    console.warn('[chargerPosts] response not JSON, inserted raw text', text);
                    feedContainer.insertAdjacentHTML('beforeend', text);
                    return;
                }
                if (!Array.isArray(data) || data.length === 0) {
                    loadMoreBtn.style.display = 'none';
                    feedContainer.insertAdjacentHTML('beforeend', '<p>No more posts to load</p>');
                    return;
                }
                const newPostsElements = [];
                data.forEach(pub => {
                    const el = renderPublication(pub);
                    feedContainer.appendChild(el);
                    newPostsElements.push(el);
                });
                console.log('[chargerPosts] new posts appended:', newPostsElements.length);
                if (newPostsElements.length && typeof afficherPosts === 'function') {
                    afficherPosts(newPostsElements);
                }
            })
            .catch(err => {
                console.error('Erreur chargement posts :', err);
            });
    });
} else {
    console.warn('[afficherPosts] click handler not attached because button missing');
}

