<?php

echo "Refreshing database...\n\n";

require __DIR__ . '/reset.php';
require __DIR__ . '/migrate.php';
require __DIR__ . '/seed.php';

echo "\nDatabase refresh completed\n";
