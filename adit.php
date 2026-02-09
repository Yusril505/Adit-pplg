<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KALKULATOR ADITYA</title>
    <link rel="stylesheet" href="tampilan.css">
</head>
<body>
    <div class="calculator">
        <h2>KALKULATOR</h2>
        <form action="" method="post">
            <input type="number" name="angka1" step="any" required>
            <select name="operator" required>
                <option value="+">+</option>
                <option value="-">-</option>
                <option value="*">*</option>
                <option value="/">/</option>
            </select>
            <input type="number" name="angka2" step="any" required>
            <button name="hitung">Hitung</button>
        </form>
        <?php
        if (isset($_POST['hitung'])) {
            $angka1 = (float) $_POST['angka1'];
            $angka2 = (float) $_POST['angka2'];
            $operator = $_POST['operator'];
            $hasil = null;

            switch ($operator) {
                case '+':
                    $hasil = $angka1 + $angka2;
                    break;
                case '-':
                    $hasil = $angka1 - $angka2;
                    break;
                case '*':
                    $hasil = $angka1 * $angka2;
                    break;
                case '/':
                    if ($angka2 == 0) {
                        $hasil = "Eror massss";
                    } else {
                        $hasil = $angka1 / $angka2;
                    }
                    break;
                default:
                    $hasil = "Eror mass";
            }

            echo "<div class='result'>Hasil: " . $hasil . "</div>";
        }
        ?>
    </div>
</body>
</html>