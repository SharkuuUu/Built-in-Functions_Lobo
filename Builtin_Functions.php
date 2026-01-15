<?php
$results = [
    "Changing the Case of Characters" => [
        "Lowercase" => strtolower("HOLY ANGEL UNIVERSITY"),
        "Uppercase" => strtoupper("holy angel university"),
        "Capitalize (First Letter Of Every Word)" => ucwords(strtolower("HOLY ANGEL UNIVERSITY"))
    ],

    "Counting Characters and Words" => [
        "Number of Characters" => strlen("Jenson Kristofer Rosal Lobo"),
        "Number of Words" => str_word_count("Jenson Kristofer Rosal Lobo")
    ],

    "Removing and Replacing Characters" => [
        "Remove whitespace from left" => ltrim("   Candy Store   "),
        "Remove whitespace from right" => rtrim("   Candy Store   "),
        "Remove whitespace (both sides)" => trim("   Candy Store   "),
        "String replace" => str_replace("Candy", "Toy", "Candy Store"),
        "String ireplace" => str_ireplace("candy", "Toy", "Candy Store"),
        "String repeat" => str_repeat("PHP ", 3)
    ],

    "Other Advanced & Useful Built-in Functions" => [
        "Substring" => substr("HOLY ANGEL UNIVERSITY", 0, 11),
        "String position" => strpos("HOLY ANGEL UNIVERSITY", "ANGEL"),
        "String contains" => str_contains("HOLY ANGEL UNIVERSITY", "ANGEL") ? "Yes" : "No",
        "String starts with" => str_starts_with("HOLY ANGEL UNIVERSITY", "HOLY") ? "Yes" : "No",
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
    <head>

        <meta charset="UTF-8">
        <title>PHP Built-in Functions</title>
        <link rel="stylesheet" href="stylesheet.css">

    </head>

    <body>
        <table>
            <tr>
                <th>Function Description</th>
                <th>Output</th>
            </tr>

            <?php foreach ($results as $section => $functions): ?>
                <tr>
                    <td colspan="2" class="section"><?= $section ?></td>
                </tr>

                <?php foreach ($functions as $label => $value): ?>
                    <tr>
                        <td><?= $label ?></td>
                        <td><?= $value ?></td>
                    </tr>
                <?php endforeach; ?>

            <?php endforeach; ?>
        </table>

<footer>
Lobo Jenson Kristofer R. | CYB-201
</footer>

</body>
</html>