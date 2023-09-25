<?php
declare(strict_types=1);

require "TextTable.php";

$lines = file('input.txt');
$chunks = array_chunk($lines, 2);

$entities = [];
$aliases = [];

$defaultName = "temp";

foreach ($chunks as $chunk) {
	$real = explode(" ", $chunk[0]);
	$alias = explode(" ", $chunk[1]);

	$mc_id = rtrim($real[0]);
	$alias_id = rtrim($alias[0]);

	array_shift($real);
	unset($alias);

	if (!empty($real)) {
		$name = rtrim(implode(" ", $real));
	} else {
		$name = ucwords(str_replace("_", " ", $alias_id));
	}

	$entities[$mc_id] = $name;
	$aliases[$mc_id] = $alias_id;
}

$columns = ['Name','Aliases','Value'];
$rows = [];
foreach ($entities as $id => $name) {
	$rows[] = ["`" . $id . "`", "`" . $aliases[$id] . "`", $name];
}

$textTable = new TextTable($columns, $rows);
$out = $textTable->render();
file_put_contents("output.txt", $out);