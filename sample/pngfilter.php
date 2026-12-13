<?php

if (is_readable('vendor/autoload.php')) {
    require 'vendor/autoload.php';
} else {
    require_once 'IO/PNG.php';
}

$options = getopt("f:sn:r:");

function usage() {
    fprintf(STDERR, "Usage: php pngfilter.php -f <png_file> [-s] [-n <filter> | -r <filter>]\n");
    fprintf(STDERR, "ex) php pngfilter.php -f test.png -s\n");
    fprintf(STDERR, "ex) php pngfilter.php -f test.png -r 4 > result.png\n");
}

if (! isset($options['f']) || (isset($options['r']) &&
    (isset($options['n']) || ! is_string($options['r']) || ! preg_match('/^[0-4]$/D', $options['r'])))) {
    usage();
    exit(1);
}

$pngfile = $options['f'];
$summalize = isset($options['s']);
$filter = isset($options['n'])? intval($options['n']): null;

if ($pngfile === "-") {
    $pngfile = "php://stdin";
} else if (is_readable($pngfile) === false) {
    usage();
    exit(1);
}

$pngdata = file_get_contents($pngfile);

$png = new IO_PNG();

try {
    $png->parse($pngdata);
    if (isset($options['r'])) {
        $png->refilter((int)$options['r']);
        echo $png->build();
    } else if (is_null($filter)) {
        $png->dumpFilter(array('summalize' => $summalize));
    } else {
        $png->changeFilter($filter);
        echo $png->build();
    }
} catch (Exception $e) {
    fprintf(STDERR, "%s\n", $e->getMessage());
    exit(1);
}
