<?php require_once("./utils/header.php") ;?>

<script>
    const pseudoUtilisateur = <?= json_encode($_SESSION['utilisateur']['pseudo']) ?>
</script>
<script src="/scripts/admin.js" defer></script>
<script src="../scripts/wsConnection.js"></script>

<div class="admin">
    <div class="menuBoutons">
        <a href="/home" class="boutonCote">Home</a>
        <a href="/discover" class="boutonCote">Discover</a>
        <a href="/messagerie" class="boutonCote">Messages</a>
        <a href="" class="boutonCote">Notifications</a>
        <a href="/creerPublication" class="boutonCote">Create content</a>
        <a href="/profil/<?= $_SESSION['utilisateur']['pseudo'] ?>" class="boutonCote">Profile</a>
    </div>

    <div class="signalements">
        <h1>Reports</h1>
        <h2>all reports : <?= $nbSignalementsTotal ?> </h2>
        <h2>reports to be processed : <?= $nbSignalementsNonTraites ?></h2>
        <h2>processed reports : <?= $nbSignalementsTraites ?></h2>

        <div class="signalementsNonTraites">
            <h3>Reports to be processed</h3>
            <table>
                <thead>
                    <tr>
                        <th>Publication ID</th>
                        <th>Reporter</th>
                        <th>Reason</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($signalementsNonTraites as $signalement): ?>
                        <tr>
                            <td><?= htmlspecialchars($signalement['id_publication']) ?></td>
                            <td><?= htmlspecialchars($signalement['pseudo']) ?></td>
                            <td><?= htmlspecialchars($signalement['raison']) ?></td>
                            <td><?= htmlspecialchars($signalement['date_signalement']) ?></td>
                            <td><button class="btProcess" data-id-publication="<?= htmlspecialchars($signalement['id_publication']) ?>" data-id-signalement="<?= htmlspecialchars($signalement['id_signalement']) ?>" data-auteur="<?= htmlspecialchars($signalement['pseudo']) ?>" data-id-auteur="<?= htmlspecialchars($signalement['id_utilisateur']) ?>">Process</button></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="pagination" data-table="nonTraites">
            <button class="prevPage">← Previous</button>
            <span class="pageInfo"></span>
            <button class="nextPage">Next →</button>
        </div>

        

        <div class="signalementsTraites">
            <h3>Processed reports</h3>
            <table>
                <thead>
                    <tr>
                        <th>Publication ID</th>
                        <th>Reporter</th>
                        <th>Reason</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($signalementsTraites as $signalement): ?>
                        <tr>
                            <td><?= htmlspecialchars($signalement['id_publication']) ?></td>
                            <td><?= htmlspecialchars($signalement['pseudo']) ?></td>
                            <td><?= htmlspecialchars($signalement['raison']) ?></td>
                            <td><?= htmlspecialchars($signalement['date_signalement']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="pagination" data-table="traites">
            <button class="prevPage">← Previous</button>
            <span class="pageInfo"></span>
            <button class="nextPage">Next →</button>
        </div>

        <div class="signalementsTous">
            <h3>All reports</h3>
            <table>
                <thead>
                    <tr>
                        <th>Publication ID</th>
                        <th>Reporter</th>
                        <th>Reason</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tousSignalements as $signalement): ?>
                        <tr>
                            <td><?= htmlspecialchars($signalement['id_publication']) ?></td>
                            <td><?= htmlspecialchars($signalement['pseudo']) ?></td>
                            <td><?= htmlspecialchars($signalement['raison']) ?></td>
                            <td><?= htmlspecialchars($signalement['date_signalement']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="pagination" data-table="tous">
            <button class="prevPage">← Previous</button>
            <span class="pageInfo"></span>
            <button class="nextPage">Next →</button>
        </div>


    </div>
    

    <dialog id="processDialog">
        <h3>Process report</h3>
        <p>Publication ID: <strong id="modal-id-publication"></strong></p>
        
            <input type="hidden" name="id_signalement" id="input-id-signalement">
            <input type="hidden" name="id_publication" id="input-id-publication">
            <input type="hidden" name="id_auteur" id="input-id-auteur">
            <input type="hidden" name="auteur" id="input-auteur">
            
            <div class="actions">
                <button type="button" name="action" value="supprimer_publication" class="btSupprimer">
                    Delete publication
                </button>
                <button type="button" name="action" value="avertir_auteur" class="btAvertir">
                    Warn author
                </button>
                <button type="button" name="action" value="ignorer" class="btIgnorer">
                    Ignore report
                </button>
            </div>
            
            <div>
                <button type="button" id="cancelBtn">Cancel</button>
            </div>
    </dialog>

    



</div>

<?php require_once("./utils/footer.php") ; ?>