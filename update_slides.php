<?php

use Illuminate\Support\Facades\DB;

$slides = DB::table('slide')->get();
$filenames = [
    'pizza_banner_1_1777690582558.png',
    'pizza_banner_2_1777690597224.png',
    'pizza_banner_3_1777690611139.png',
    'pizza_banner_4_1777690625735.png'
];

foreach ($slides as $i => $slide) {
    if (isset($filenames[$i])) {
        DB::table('slide')->where('id', $slide->id)->update(['image' => $filenames[$i]]);
        echo "Updated slide " . $slide->id . "\n";
    }
}
