<!DOCTYPE html>
<html>

<body>
    <title>TP1 form</title>

    <h1>TP1</h1>

    <link rel="stylesheet" href="styles.css">

    <?php

    // display PHP errors
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    error_reporting(E_ALL);

    class Film
    {
        public string $judul;
        public string $genre;
        public int $durasi;
        public float $hargaTiket;

        public function __construct(
            string $judul,
            string $genre,
            int $durasi,
            float $hargaTiket
        ) {
            $this->judul = $judul;
            $this->genre = $genre;
            $this->durasi = $durasi;
            $this->hargaTiket = $hargaTiket;
        }
    }

    $films = [];

    // read data.txt and store the array in $films
    if (filesize("./data.json") > 0) {
        $file = fopen("./data.json", "r");
        $data = fread($file, filesize("./data.json"));
        $films = json_decode($data, true);
        fclose($file);
    }


    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        switch ($_POST["filmType"]) {
            case "add":
                // add new film to $films
                $newFilm = new Film($_POST["judul"], $_POST["genre"], (int)$_POST["durasi"], (float)$_POST["hargaTiket"]);
                array_push($films, $newFilm);

                // save $films to data.json
                $file = fopen("./data.json", "w");
                fwrite($file, json_encode($films));
        }
    }

    echo var_dump($films);

    ?>

    <form method="POST">
        Title: <input type="text" name="judul"><br>
        Genre: <input type="text" name="genre"><br>
        Duration (seconds): <input type="text" name="durasi"><br>
        Price/ticket: <input type="text" name="hargaTiket"><br>

        <!-- filmType: add -->
        <input type="text" name="filmType" value="add" style="display: none">

        <button type="submit">Tambah Film</button>
    </form>

</body>

</html>
