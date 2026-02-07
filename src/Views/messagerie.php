<div class="conversations">
    <button>Start a new conversation</button>
    <?php
        if($convs!==null){
            foreach($convs as $conv){
            echo '
            <div class="conv">
                <img src="/img/' . htmlspecialchars($conv['pseudo']) . '.png" alt="photoProfil">
                <h3>' . htmlspecialchars($conv['pseudo']) . '</h3>
                <span>' . htmlspecialchars($conv['lastMessage']) . '</span>
            </div>';
        } 
        
    }?>
</div>
<div class="convSelectionnee">
    <input type="text" name="message">
    <button>Send</button>
</div>