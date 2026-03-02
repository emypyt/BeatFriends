<?php
require_once("./Models/Publication.php");
require_once("./Models/Utilisateur.php");

class PublicationController
{

    private $connexion;

    public function __construct($connexion)
    {
        $this->connexion = $connexion;
    }

    public function creerPublication()
    {
        $msgContenu = null;
        $msgLien = null;
        $msgImage = null;
        $nomImage = null;

        if (!empty($_POST)) {

            $msgContenu = Publication::verifierContenu($_POST['contenu']);
            $msgLien = Publication::verifierLien($_POST['lien']);

            //Vérification de l'image
            if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
                $msgImage = Publication::verifierImage($_FILES['photo']);
            }

            $id = Utilisateur::getId($_SESSION['utilisateur']['pseudo'], $this->connexion);

            if (empty($msgContenu) && empty($msgLien) && empty($msgImage)) {

                if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                    $nomImage = uniqid() . "_" . $_FILES['photo']['name'];
                    move_uploaded_file(
                        $_FILES['photo']['tmp_name'],
                        "./img/" . $nomImage
                    );
                }

                $id = Utilisateur::getId($_SESSION['utilisateur']['pseudo'], $this->connexion);

                $_SESSION['publication'] = [
                    'contenu' => trim($_POST['contenu']),
                    'utilisateur' => $id,
                    'image' => $nomImage,
                    'lien' => trim($_POST['lien']),
                ];

                Publication::enregistrerBDD(
                    trim($_POST['contenu']),
                    $id,
                    $nomImage,
                    trim($_POST['lien']),
                    $this->connexion
                );

                header("Location: /profil/" . $_SESSION['utilisateur']['pseudo']);
                exit();
            }
        }

        require './Views/creaPublication.php';
        exit();
    }

    public function suppPublication()
    {
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $pattern = '#^/suppPost/([0-9]+)$#';

        if (preg_match($pattern, $path, $matches)) {
            $idPublication = (int)$matches[1];
            Publication::suppPublication($idPublication, $this->connexion);

            // renvoyer JSON pour le JS
            header('Content-Type: application/json');
            echo json_encode(['success' => true]);
            return;
        }

        // Si l'URL ne match pas
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'ID invalide']);
    }

   public function chargerPosts()
{
    if (!isset($_SESSION['feed']) || !isset($_SESSION['feedIndex'])) {
        http_response_code(400);
        echo "Aucun post à charger";
        return;
    }

    $feed = $_SESSION['feed'];
    $index = $_SESSION['feedIndex']+15;
    $postsToLoad = array_slice($feed, $index, 15);

    $html = "";
    foreach ($postsToLoad as $publication) {
        $html .= '<article class="posts" id="' . htmlspecialchars($publication['id_publication']) . '">
            <div>
                <a href="/profil/' . htmlspecialchars($publication['pseudo']) . '">
                    <img src="/img/' . htmlspecialchars($publication['pseudo']) . '" alt="profile picture" class="photoProfilPublication">
                    <h3>' . htmlspecialchars($publication['pseudo']) . '</h3>
                </a>
            </div>
            <h4>' . htmlspecialchars($publication['contenu']) . '</h4>
            <a class="lienPublicationDeezer" target="_blank" href="' . htmlspecialchars($publication['lien'] ?? '') . '">Link</a>
            <div class="likeCommentaire">
                <div class="contenaire">' .
                    ($publication['like'] 
                        ? "<button class='like'><i class='fa-solid fa-heart'></i></button>"
                        : "<button class='like'><i class='fa-regular fa-heart'></i></button>"
                    ) . 
                    '<p>' . $publication['nbLike'] . '</p>
                </div>
                <div class="contenaire">
                    <button class="btCommenter"><i class="fa-regular fa-comment"></i></button>
                    <p>' . $publication['nbCommentaire'] . '</p>
                </div>
            </div>
            <p class="date">' . htmlspecialchars($publication['date_publication']) . '</p>
            <p>
                <button class="btSignaler" data-post-id="' . htmlspecialchars($publication['id_publication']) . '">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </button>
            </p>
        </article>';
    }

    $_SESSION['feedIndex'] = $_SESSION['feedIndex'] + count($postsToLoad);
    // Si on arrive à la fin du feed
        if ($_SESSION['feedIndex'] >= count($_SESSION['feed'])) {
            $minDate = min(array_column($_SESSION['feed'], 'date_publication'));
            $nouveauxPosts = Publication::getPublications($this->connexion, $minDate);

            // filtrer pour éviter doublons
            $idsExistants = array_column($_SESSION['feed'], 'id_publication');
            $nouveauxPosts = array_filter($nouveauxPosts, fn($p) => !in_array($p['id_publication'], $idsExistants));

            if (!empty($nouveauxPosts)) {
                $_SESSION['feed'] = array_merge($_SESSION['feed'], $nouveauxPosts);
            }
        }

    echo $html;
}
    }

