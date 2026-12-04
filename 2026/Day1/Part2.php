<?php

declare(strict_types=1);

/**
 * --- Part Two ---
 *
 * That worked perfectly! The Elves quickly locate all the contraptions, apparatuses, and gizmos they need.
 *
 * While they're loaded onto the train, you go to help the Elves looking for the remaining three types of things
 * they need: thingamabobs, thingamajigs, and screws. One of the Elves vaguely recalls her grandfather complaining
 * about how he had to walk all the way across the shed every time he needed a thingamajig, thingamabob, or a screw,
 * since there were always so few containers of each.
 *
 * This time, you'll need to identify the three least common IDs in the list. In the example list above,
 * the three least common IDs are 45, 78, and 55; these multiply together to produce 193050.
 *
 * Analyze your list of IDs again. What do you get if you multiply together the three IDs which appear least often?
 */

function processFile(string $filename): int
{
    $data = file($filename);

    $data = array_map('trim', $data);
    $counts = array_count_values($data);
    asort($counts);

    $value = 1;
    for($i = 0; $i < 3; $i++) {
        $id = key($counts);
        $value *= $id;
        next($counts);
    }

    return $value;
}

echo "Example Result: ".processFile('example.txt')."\n";
echo "Input Result: ".processFile('input.txt')."\n";

// Your puzzle answer was 16309368.
