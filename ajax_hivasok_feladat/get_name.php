<?php

$tomb = [ 
    ["id" => 1, "name" => "Kiss Pista", "birthday" => "1961.01.01"],
    ["id" => 2, "name" => "Nagy Máté", "birthday" => "1999.12.31"],
    ["id" => 3, "name" => "Varga Elenonóra", "birthday" => "2010.01.01"],
    ["id" => 4, "name" => "Béby Blanka", "birthday" => "2018.03.01"],
    
    ["id" => 5, "name" => "Tóth Gergely", "birthday" => "1985.07.15"],
    ["id" => 6, "name" => "Szabó Zsófia", "birthday" => "1978.03.22"],
    ["id" => 7, "name" => "Kovács Dániel", "birthday" => "2001.09.10"],
    ["id" => 8, "name" => "Farkas Eszter", "birthday" => "1995.11.05"],
    ["id" => 9, "name" => "Balogh Ádám", "birthday" => "1969.12.12"],
    ["id" => 10, "name" => "Molnár Petra", "birthday" => "2008.06.30"],
    ["id" => 11, "name" => "Lakatos László", "birthday" => "1972.02.28"],
    ["id" => 12, "name" => "Horváth Emese", "birthday" => "1989.04.17"],
    ["id" => 13, "name" => "Gulyás Attila", "birthday" => "2003.08.23"],
    ["id" => 14, "name" => "Vass Katalin", "birthday" => "2016.05.19"],
    ["id" => 15, "name" => "Simon Richárd", "birthday" => "1992.10.11"]

];

header("Content-Type: application/json");

$id = isset($_GET['id']) ? intval($_GET['id']) : -1;

$found = null;
foreach ($tomb as $item) {
    if ($item['id'] === $id) {
        $found = $item;
        break;
    }
}

if ($found) {
    echo json_encode($found);
} else {
    echo json_encode( [
        "id" => -1,
        "name" => "Nem létező név",
        "birthday" => "1900.01.01"
    ]);
}

/*
	//Lineáris keresés
	$i = 0;
	while( $i<count($tomb) && $tomb[$i]["id"] != $id ){
		$i++;
	}
	if($i< count($tomb) ){
		$json =	json_encode( $tomb[$i] );

	} else{
		$json =	json_encode( array("id" => -1, "name" => "Nem létezõ név", "birthday" => "1900.01.01" );
	}
	header("content-type: text/json");
	echo $json;
*/

?>
