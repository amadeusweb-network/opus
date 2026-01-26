<?php
$sections = [
	'signup-welcome' => htmlUX::article(htmlUX::aSet50),
	'join-the-network' => htmlUX::article(htmlUX::aSet50),
	'remuneration' => htmlUX::article(htmlUX::aSet100),
];

$fol = __DIR__ . '/data/';
$op = [htmlUX::keyOf(htmlUX::artAllHAuto)];
foreach ($sections as $item => $boxType)
	$op[] = $boxType . NEWLINE . returnLines(disk_file_get_contents($fol . $item . '.md')) . NEWLINE . htmlUX::keyOf(htmlUX::artClose) . BRNL;
$op[] = htmlUX::keyOf(htmlUX::artAllClose);

// ~ ~ ~ ~ ~ ~ ~ ~ ~ ~ ~ ~ ~ ~ ~ ~ ~ ~ ~ ~ ~ 

sectionId(nodeValue(), 'container my-4');

/*
echo htmlUX::valueOf(htmlUX::cbOPEN);
renderAny(__DIR__ . '/_/signup/_meta.md');
echo htmlUX::valueOf(htmlUX::cbCLOSE);
*/

$op = ENGAGESANSCB . implode(NEWLINES2, $op);
renderWith($op, renderSET::create(features::engage)->echo()->noParas()->noCB());

sectionEnd();
