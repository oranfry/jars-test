<?php

global $ids, $token, $version;


$data = [(object) [
    'type' => 'artist',
    'id' => $ids['artist']['Lorde'],
    'name' => 'Lorde',
]];

change("Re-saving Lorde unchanged");

save_expect($data, function ($output, $original) {});

return [
    'album_artists' => require TEST_HOME . '/asset/data/album-artists-2.php',
];
