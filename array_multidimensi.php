<?php

$transaksi = [
    [
        "id" => "user-001",
        "user" => "dimas",
        "items" => [
            "tumbler",
            "sepatu",
            "sandal",
        ],
    ],
    [
        "id" => "user-002",
        "user" => "abdul",
        "items" => [
            "tisu",
            "kertas",
            "pensil",
        ],
    ],
    [
        "id" => "user-003",
        "user" => "dodi",
        "items" => [
            "penas",
            "kipas",
            "mouse",
        ],
    ],
];

echo $transaksi[1]["items"][0];



