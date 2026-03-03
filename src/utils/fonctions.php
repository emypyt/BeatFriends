<?php

    function affMessErr(?string $msg=null){
        echo "<span class='erreur'>$msg</span>" ;
    }

    function timeAgoEnglish($date){
        try{
            $dt = ($date instanceof DateTimeInterface) ? DateTimeImmutable::createFromMutable((new DateTime())->setTimestamp($date->getTimestamp())) : new DateTimeImmutable($date);
        }catch(Exception $e){
            return '';
        }

        $now = new DateTimeImmutable();
        $diff = $now->getTimestamp() - $dt->getTimestamp();

        if($diff < 0){
            return 'just now';
        }

        $secondsInHour = 3600;
        $secondsInDay = 86400;

        if($diff < $secondsInDay){
            $hours = (int) floor($diff / $secondsInHour);
            if($hours < 1){
                return 'less than an hour ago';
            }
            return $hours === 1 ? '1 hour ago' : $hours . ' hours ago';
        }

        if($diff < 7 * $secondsInDay){
            $days = (int) floor($diff / $secondsInDay);
            return $days === 1 ? '1 day ago' : $days . ' days ago';
        }

        $interval = $now->diff($dt);
        if($interval->y >= 1){
            return $dt->format('j F Y');
        }

        return $dt->format('j F');
    }
?>