<?php

namespace MyApp ;

use Ratchet\ConnectionInterface;
use Ratchet\MessageComponentInterface;

class Chat implements MessageComponentInterface
{
    protected $clients;
    protected $pseudoVersConnexion ;
    protected $connexionVersPseudo ;

    public function __construct() {
        $this->clients = new \SplObjectStorage;
        $this->pseudoVersConnexion = [] ;
        $this->connexionVersPseudo = [] ;
    }

    public function onOpen(ConnectionInterface $conn) {
        $this->clients->attach($conn);
        echo "New connection! ({$conn->resourceId})\n";
    }

    public function onMessage(ConnectionInterface $from, $msg) {

        $data = json_decode($msg) ;
        if($data->type=="auth"){
            $pseudo = $data->pseudo ;
            $this->pseudoVersConnexion[$pseudo] = $from ;
            $this->connexionVersPseudo[$from->resourceId] = $pseudo ;
            foreach($this->clients as $client){
                $client->send("Hello server") ;
            }
        }
        else if($data->type=='message' && isset($this->pseudoVersConnexion[$data->to])){
            $this->pseudoVersConnexion[$data->to]->send(json_encode($data)) ;
        }
        else if(isset($this->pseudoVersConnexion[$data->to]) && $data->type=="notif"){
                $this->pseudoVersConnexion[$data->to]->send(json_encode($data)) ;
        }

    }

    public function onClose(ConnectionInterface $conn) {
        $this->clients->detach($conn);
        $pseudo = $this->connexionVersPseudo[$conn->resourceId] ;
        unset($this->pseudoVersConnexion[$pseudo]);
        unset($this->connexionVersPseudo[$conn->resourceId]) ;
        echo "Connection {$conn->resourceId} has disconnected\n";
    }

    public function onError(ConnectionInterface $conn, \Exception $e) {
        echo "An error has occurred: {$e->getMessage()}\n";

        $conn->close();
    }
}
?>
