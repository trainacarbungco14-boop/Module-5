<!--- Carbungco, Traina C. | WD-201 --->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP String Built-in Functions</title>

    <style>
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: linear-gradient(135deg, #fdfbfb, #ebedee);
            padding: 30px;
            color: #333;
        }

        h2 {
            margin-top: 40px;
            padding: 10px 15px;
            background: #e63946;
            color: #fff;
            border-radius: 6px;
            font-size: 18px;
            letter-spacing: 0.5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
        }

        td, th {
            padding: 12px 15px;
            border-bottom: 1px solid #e0e0e0;
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        tr:hover {
            background-color: #ffecec;
            transition: background-color 0.3s ease;
        }

        th {
            background-color: #f1f1f1;
            text-align: left;
            font-weight: 600;
        }

        .func {
            width: 35%;
            font-weight: 600;
            color: #1d3557;
            background-color: #f4f6fb;
        }

        .page-header {
            text-align: center;
            margin-bottom: 40px;
            padding: 25px 20px;
            background: linear-gradient(135deg, #e63946, #b71c1c);
            border-radius: 10px;
            color: #fff;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
        }

        .page-header h1 {
            margin: 0;
            font-size: 32px;
            letter-spacing: 1px;
        }

        .page-header p {
            margin-top: 8px;
            font-size: 14px;
            opacity: 0.9;
        }
    </style>
</head>

<body>

<header class="page-header">
    <h1>Built-in Functions - Module 5</h1>
    <p>Carbungco, Traina C.</p>
</header>

<?php
$caseString   = "HOLY ANGEL UNIVERSITY";
$nameString   = "Migs Capulong";
$modifyString = "   Wow! Computing is Fun!   ";
?>

<!--- Changing the Case of Characters --->
<h2>Changing the Case of Characters</h2>
<table>
    <tr>
        <td class="func">Lowercase</td>
        <td><?= strtolower($caseString);?></td>
    </tr>
    <tr>
        <td class="func">Uppercase</td>
        <td><?= strtoupper($caseString);?></td>
    </tr>
    <tr>
        <td class="func">Capitalize</td>
        <td><?= ucwords(strtolower($caseString));?></td>
    </tr>
</table>

<!--- Counting Characters and Words --->
<h2>Counting Characters and Words</h2>
<table>
    <tr>
        <td class="func">Number of Characters</td>
        <td><?= strlen($nameString);?></td>
    </tr>
    <tr>
        <td class="func">Number of Words</td>
        <td><?= count(explode(" ", trim($nameString)));?></td>
    </tr>
</table>

<!--- Removing and Replacing Characters --->
<h2>Removing and Replacing Characters</h2>
<table>
    <tr>
        <td class="func">Remove whitespaces from left</td>
        <td><?= ltrim($modifyString, "Wow! ");?></td>
    </tr>
    <tr>
        <td class="func">Remove whitespaces from right</td>
        <td><?= rtrim($modifyString, " !");?></td>
    </tr>
    <tr>
        <td class="func">Remove whitespace from left and right</td>
        <td><?= trim($modifyString, "Wow! , !");?></td>
    </tr>
    <tr>
        <td class="func">String replace</td>
        <td><?= str_replace("Fun", "Awesome", $modifyString);?></td>
    </tr>
    <tr>
        <td class="func">String ireplace</td>
        <td><?= str_ireplace("computing", "Computing", $modifyString);?></td>
    </tr>
    <tr>
        <td class="func">String Repeat</td>
        <td><?= str_repeat("Computing ", 3);?></td>
    </tr>
</table>

<!--- Other Built-in Functions --->
<h2>Other Built-in Functions</h2>
<table>
    <tr>
        <td class="func">Substring (substr)</td>
        <td><?= substr($caseString, 0, 4);?></td>
    </tr>
    <tr>
        <td class="func">String Position (strpos)</td>
        <td><?= strpos($caseString, "UNIVERSITY");?></td>
    </tr>
    <tr>
        <td class="func">Case-insensitive Position (stripos)</td>
        <td><?= stripos($caseString, "Holy");?></td>
    </tr>
    <tr>
        <td class="func">Last Position (strrpos)</td>
        <td><?= strrpos($caseString, "ANGEL");?></td>
    </tr>
    <tr>
        <td class="func">Last Case-insensitive Position (strripos)</td>
        <td><?= strripos($caseString, "angel");?></td>
    </tr>
    <tr>
        <td class="func">Substring from first occurrence (strstr)</td>
        <td><?= strstr($caseString, "ANGEL");?></td>
    </tr>
    <tr>
        <td class="func">Case-insensitive strstr (stristr)</td>
        <td><?= stristr($caseString, "angel");?></td>
    </tr>
    <tr>
        <td class="func">Regular Expression Replace (preg_replace)</td>
        <td><?= preg_replace("/ANGEL/", "A", $caseString);?></td>
    </tr>
    <tr>
        <td class="func">Check Pattern (preg_match)</td>
        <td><?= preg_match("/ANGEL/", $caseString) ? "Found" : "Not Found";?></td>
    </tr>
</table>

</body>
</html>
