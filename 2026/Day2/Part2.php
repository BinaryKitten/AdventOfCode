<?php

declare(strict_types=1);

/**
 * --- Part Two ---
 *
 * Unfortunately, you've confirmed the Elves' suspicions: this program simply won't take the robot far enough.
 *
 * The Elves would just give the robot a longer program, but some of the keys on their keyboard are broken,
 * so they can't type the letters they need. The only thing they can do is rearrange the colors in the existing program.
 *
 * However, they do know a trick for making the robot travel long distances. Whenever the robot is about to move,
 * it should always get the instruction that would cause it to move the furthest. So, if the robot is at an orange
 * waypoint, it would be best if the robot's next instruction were o (for distance 6); if there aren't any o
 * instructions left, the next-best instruction would be r (for distance 5), and so on.
 *
 * So, your job is to rearrange the colors in the robot's program so that each color causes the robot to move as far
 * as possible. For example, suppose the robot had an initial program of rybryb:
 *
 * The robot starts at a red waypoint.
 * The first instruction in the rearranged program could be r (distance 6), y (distance 2), or b (distance 4),
 * so the first instruction should be r.
 * The next instruction could again be r (distance 6), y (distance 2), or b (distance 4),
 * so the next instruction should be r.
 * Next, there are no more r instructions left to use; the options are y (distance 2) or b (distance 4).
 * So, the next instruction should be b.
 * Now, the options are b (distance 6) or y (distance 4), so the next instruction should again be b.
 * Finally, the only instructions left are all y, so the last two instructions will both be y
 * (distance 4, then distance 6).
 *
 * So, the program rybryb could be rearranged into rrbbyy, giving a total distance of 32.
 *
 * Here are a few more examples:
 *
 * The program vrvbvg could be rearranged into rvvvbg, a total distance of 33.
 * The program groovyyoyo could be rearranged for a total distance of 55.
 * The program roygbvroygbvroygbv could be rearranged for a total distance of 103.
 *
 * Use the Elves' trick to rearrange the instructions in the program. Starting at a red waypoint, what distance
 * would the rearranged program cause the robot to travel?
 * Starting at a red waypoint, what distance would the program cause the robot to travel?
 */

CONST MARKER = 'roygbv';

function processFile(string $filename): int
{
    return $filename
            |> file_get_contents(...)
            |> trim(...)
            |> runProgram(...);
}

function runProgram(string $program): int
{
    $markers = str_repeat(MARKER, strlen($program));
    $position = 0;

    foreach(str_split($program) as $char) {
        do {
            $position++;
            $markerChar = $markers[$position];
        } while($char !== $markerChar);
    }

    return $position;
}

function rearrange_program(string $program): string
{
    $programArray = str_split($program);
    $newProgram = '';

    $markers = str_repeat(MARKER, strlen($program));

    $position = 0;

    // loop through program
    // assign distance from current position to each in program
    // pull 1st highest distance item from program and append to new Program
    // move position by distance

    foreach($programArray as $original) {
        $array = array_count_values($programArray);
        $distances = array_fill_keys(array_keys($array), 0);
        foreach ($distances as $char2 => &$distance) {
            do {
                $distance++;
                $markerChar = substr($markers, $position + $distance, 1);
            } while ($markerChar !== '' && $char2 !== $markerChar);
        }

        arsort($distances);

        $replacement = array_key_first($distances);
        $position += array_first($distances);
        unset($programArray[array_search($replacement, $programArray)]);

        $newProgram .= $replacement;
    }

    return $newProgram;
}

$examples = [
    'rybryb',
    'vrvbvg',
    'groovyyoyo',
    'roygbvroygbvroygbv',
];

foreach($examples as $example) {
    echo "'$example' becomes ";
    $newProgram = rearrange_program($example);
    echo "'$newProgram'";
    echo 'for a total distance of ';
    echo runProgram($newProgram) . "\n";
}

$inputResult = file_get_contents('input.txt')
        |> trim(...)
        |> rearrange_program(...)
        |> runProgram(...);

echo "Input Result: $inputResult\n";

// Your puzzle answer was 6007.
