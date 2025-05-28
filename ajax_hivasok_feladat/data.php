<?php
/*
$tomb = [
		array('id'=> 1, 'name' => 'Kiss Pista', 'birthday' => '1961.01.01'),
		array('id'=> 2, 'name' => 'Nagy Máté', 'birthday' => '1999.12.31'),
		array('id'=> 3, 'name' => 'Varga Elenonóra', 'birthday' => '2010.01.01'),
		array('id'=> 4, 'name' => 'Béby Blanka', 'birthday' => '2018.03.01'),
];


$idToFind = null;
if (isset($_GET['id']))
{
    $idToFind = intval($_GET['id']); // from URL
} 


elseif (isset($_POST['id'])) 
{
    $idToFind = intval($_POST['id']); // from form
}

if ($idToFind !== null) 
{
    $ids = array_column($tomb, 'id');
    $key = array_search($idToFind, $ids);

    if ($key !== false) {
        $person = $tomb[$key];
        echo "Name: " . htmlspecialchars($person['name']);
    } else {
        echo "ID not found.";
    }
} 


else 
{
    echo "Please provide an ID.";
}

?>
*/