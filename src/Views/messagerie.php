<?php
require_once("./utils/header.php") ;
?>
<script>
    const pseudoUtilisateur = <?= json_encode($_SESSION['utilisateur']['pseudo']) ?>
</script>
<div class="messagerie">
    <div class="conversations">
    <button>Start a new conversation</button>
    <div class = 'chercherUtilisateur hidden'>
        <h4>Search for a user</h4>
        <input type="text" name="pseudo" placeholder="Search for a user">
        <div class="resultat"></div>
    </div>
    <?php
        if($convs!==null){
            foreach($convs as $conv){
            echo '
            <div class="conv">
                <img src="/img/' . htmlspecialchars($conv['pseudo_autre']) . '" alt="photoProfil">
                <h4>' . htmlspecialchars($conv['pseudo_autre']) . '</h4>
                <span>' . htmlspecialchars($conv['contenu']) . '</span>
            </div>';
        } 
        
    }?>
    </div>
    <div class="convSelectionnee">
        <input type="text" name="message">
        <button>Send</button>
    </div>
</div>
<script src="../scripts/timeago.js"></script>
<script src = "../scripts/wsConnection.js"></script>
<script src="../scripts/envoyerMessage.js"></script>
<script src="../scripts/messagerie.js" defer></script>

<?php
require_once("./utils/footer.php") ;
?>