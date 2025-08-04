<?php
/**
 * TermTest2: Packet Weight Converter
 * Converts packet weight (in kg) into total weight (kg or lbs)
 *
 * PHP version 7.1+
 * 
 * @author ANSAL MUHAMMED
 * @version 1.1 (August 4, 2025)
 */

$file = "termtest2.php";
$date = "15-03-2023";
$title = "Rog's WEB2023 TermTest2";
$description = "TermTest2";
$banner = "This Lab Contains TermTest2 File";

include("header.php");

$errorMsg = "";
$weightInput = "";
$numberInput = "";
$typeInput = "";
$output = "";

// Form submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $weightInput = trim($_POST["weight"]);
    $numberInput = trim($_POST["number"]);
    $typeInput = $_POST["type"] ?? "";

    // Validation
    if ($weightInput === "") {
        $errorMsg .= "You must enter something into the text box weight.<br>";
    }

    if ($numberInput === "") {
        $errorMsg .= "You must enter something into the text box number of packets.<br>";
    }

    if ($weightInput !== "" && !is_numeric($weightInput)) {
        $errorMsg .= "Weight must be numeric. You entered: \"" . htmlspecialchars($weightInput) . "\"<br>";
    }

    if ($numberInput !== "" && !is_numeric($numberInput)) {
        $errorMsg .= "Number of packets must be numeric. You entered: \"" . htmlspecialchars($numberInput) . "\"<br>";
    }

    if (is_numeric($weightInput) && $weightInput <= 0 || is_numeric($numberInput) && $numberInput <= 0) {
        $errorMsg .= "Please enter positive non-zero values for both weight and number of packets.<br>";
    }

    // If errors exist, clear inputs
    if ($errorMsg !== "") {
        $weightInput = "";
        $numberInput = "";
        $typeInput = "";
    } else {
        // Perform conversion only if no errors
        $totalWeight = $weightInput * $numberInput;

        if ($typeInput === "kilograms") {
            $output = "$weightInput Kg x $numberInput packets = " . $totalWeight . " Kg";
        } else {
            $output = "$weightInput Kg x $numberInput packets = " . round($totalWeight * 2.205, 2) . " lbs";
        }
    }
}
?>

<h1>TermTest 2: Packet Weight Converter</h1>
<h4>This webpage calculates the combined weight of multiple packets. Enter the weight of a single packet (in kg) and the number of packets to get the total weight in your desired unit.</h4>
<h4>Note: 1 kilogram = 2.205 pounds.</h4>

<form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
    <?php if ($errorMsg !== "") echo "<div style='color:red;'>$errorMsg</div>"; ?>

    <h2>Weight of Packet in Kilograms: <input type="text" name="weight" value="<?php echo htmlspecialchars($weightInput); ?>"></h2>
    <h2>Total Number of Packets: <input type="text" name="number" value="<?php echo htmlspecialchars($numberInput); ?>"></h2>

    <h2>Type of weight required:</h2>
    <label><input type="radio" name="type" value="kilograms" <?php if ($typeInput == "kilograms") echo "checked"; ?>> Kilograms</label><br>
    <label><input type="radio" name="type" value="pounds" <?php if ($typeInput == "pounds") echo "checked"; ?>> Pounds</label><br>

    <input type="submit" value="Convert">

    <h2>Converted Result:
        <input type="text" name="output" value="<?php echo htmlspecialchars($output); ?>" readonly>
    </h2>
</form>

<?php include("footer.php"); ?>
