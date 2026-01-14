<?php
namespace Validation;

function sanitizeData($data){
    /**
     * Santizes data by trimming, removing slashes, and converting special character to HTML entities
     * 
     * @var mixed
     */
    $data = trim($data);
    $data = stripslashes($data); 
    $data = htmlspecialchars($data);
    return $data;
}


?>