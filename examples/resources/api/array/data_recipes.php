<?php

return <<<array
[
    "empty" => [
        "some1" => ["id" => 1, "text" => "qwerty"],
        "some2" => null,
        "some_list" => [
            ["id" => 1, "text" => "qwerty"],
            ["id" => 2, "text" => "asdfg"],
            null,
            null,
            ["id" => 3, "text" => "zxcvb"]
        ]
    ],
	"self_config_empty" => [ ],
    "recursive_correct" => [
        "chain1" => [
            "data" => 1,
            "next" => [
                "data" => 2,
                "next" => [
                    "data" => 3
                ]
            ]
        ],
        "chain2" => [
            "data" => 1,
            "next" => [
                "data" => 2,
                "next" => [
                    "data" => 3,
                    "next" => null
                ]
            ]
        ]
    ],
    "recursive_error" => [
        "chain1" => [
            "data" => 1,
            "next" => [
                "data" => 2,
                "next" => [
                    "data" => 3
                ]
            ]
        ],
        "chain2" => [
            "data" => 1,
            "next" => [
                "data" => 2,
                "next" => [
                    "data" => 3,
                    "next" => null
                ]
            ]
        ]
    ]
]
array;
