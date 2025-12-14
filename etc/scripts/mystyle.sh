#!/bin/bash

DIR=$(dirname $(realpath "$0"))

echo "Mystyle prepare"
echo ""
"$DIR"/../../vendor/bin/php-cs-fixer \
	--config="$DIR"/../../etc/php-cs-fixer/mystyle_prepare.php fix \
	"$DIR"/../../src \
	"$DIR"/../../examples
echo ""

echo "Mystyle make"
echo ""
"$DIR"/../../vendor/bin/php-cs-fixer \
	--config="$DIR"/../../etc/php-cs-fixer/mystyle.php fix \
	"$DIR"/../../src \
	"$DIR"/../../examples
echo ""