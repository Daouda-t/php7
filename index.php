<?php


//$password = readline("inserisci la tua password: \n");

//almeno 8 caratteri
function checklength($string){
    if(strlen($string)>=8){
        return true;
}
echo "la password deve essere lunga almeno 8 caratteri \n";
return false;
}
//$firstrule=checklength($password);
//var-dump($firstrule);

//almeno una maiuscolo

function checkUppercase($string){
    for($i=0; $i<strlen($string); $i++){
        if(ctype_upper($string[$i])){
            return true;
        }
    }
    echo "manca una lettera maiuscola \n";
    return false;
}

//$secondrule=checkUppercase($password);
var_dump($secondrule);

//almeno un numero
function checkNumber($string){
    for($i=0; $i<strlen($string); $i++){
        if(is_numeric($string[$i])){
            return true;
        }
    }
    echo "Almeno un carattere numerico \n";
    return false;
}
//$thisdrule = checkNumber($password);
//var_dump($thisdrule);

//almeno un carattere speciale
function checkSpecial($string){
    $special_chars = ['!', '@', '?', '$'];
    for($i=0; $i<strlen($string); $i++){
        if(in_array($string[$i], $special_chars)){
            return true;
        }
    }
    echo "Almeno un carattere speciale \n";
    return false;
}

//$fourthrule = checkSpecial($password);
//var_dump($fourthrule);

function checkpassword($string){
    $firstrule = checklength($string);
    $secondrule = checkUppercase($string);
    $thisdrule = checkNumber($string);
    $fourthrule = checkSpecial($string);

    if($firstrule && $secondrule && $thisdrule && $fourthrule){
        echo "password accettata \n";
    }

    return $firstrule && $secondrule && $thisdrule && $fourthrule;

}

//var_dump(checkpassword($password));

do{
$password = readline("scrivi la tua password: \n");
}while(!checkpassword($password));