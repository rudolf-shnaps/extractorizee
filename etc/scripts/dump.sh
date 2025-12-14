#!/bin/bash

DIR=$(dirname $(realpath "$0"))
PREFIX="";

if [[ -n "$1" ]]; then
	PREFIX="-($1)"
fi

NAME="$(date +"%d.%m.%Y-%H.%M.%S")${PREFIX}.tar.gz"

tar -czf "$NAME" \
	"$DIR"/../../src \
	"$DIR"/../../etc \
	"$DIR"/../../examples \
	"$DIR"/../../dev \
	"$DIR"/../../composer.json \
	"$DIR"/../../composer.lock \
	"$DIR"/../../.gitignore \
	"$DIR"/../../.gitattributes \
	"$DIR"/../../phpstan.neon \
	"$DIR"/../../phpunit.xml \
	"$DIR"/../../README.md

mv "$NAME" "$DIR"/../../.dump