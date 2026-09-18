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
    error_reporting(E_ERROR);

    session_start();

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

        public function getJudul()
        {
            return $this->judul;
        }
    }

    $films = [];

    // read data.txt and store the array in $films
    if (filesize("./data.json") > 0) {
        $file = fopen("./data.json", "r");
        $data = fread($file, filesize("./data.json"));
        $films = json_decode($data);
        fclose($file);
        $films = array_values($films);
    }

    $shownFilms = $films;

    function saveFilms($films)
    {
        // save $films to data.json
        $file = fopen("./data.json", "w");
        fwrite($file, json_encode($films));
        $shownFilms = $films;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if ($_POST["actionType"] == "add") {
            // add new film to $films
            $newFilm = new Film($_POST["judul"], $_POST["genre"], (int)$_POST["durasi"], (float)$_POST["hargaTiket"]);
            array_push($films, $newFilm);
            $films = array_values($films);
            saveFilms($films);
        } else if ($_POST["actionType"] == "del") {
            unset($films[$_POST["idx"]]);
            $films = array_values($films);
            saveFilms($films);
        } else if ($_POST["actionType"] == "find") {
            echo $_POST["judul"];
            $shownFilms = array_filter($films, function ($v, $k) {
                return $v->judul == $_POST["judul"] || $_POST["judul"] == "";
            }, ARRAY_FILTER_USE_BOTH);
            $shownFilms = array_values($shownFilms);
        }
    }

    ?>

    <form method="POST">
        Title: <input type="text" name="judul"><br>
        Genre: <input type="text" name="genre"><br>
        Duration (seconds): <input type="text" name="durasi"><br>
        Price/ticket: <input type="text" name="hargaTiket"><br>
        <button type="submit" name="actionType" value="add">Add Film</button>
    </form>

    <form method="POST">
        Find: <input type="text" name="judul"><br>
        <button type="submit" name="actionType" value="find">Find Film</button>
    </form>

    <form method="POST">
        <!-- actionType: del -->
        <input type="text" name="actionType" value="del" style="display: none">

        <ul>
            <?php
            if (count($shownFilms) > 0) {
                $html = "";
                for ($i = 0; $i < count($shownFilms); $i++) {
                    $html .= '<li>' . $shownFilms[$i]->judul;
                    $html .= '<button class="del-button" type="submit" name="idx" value=' . (string)$i . '>Del</button>';
                    $html .= '</li>';
                }
                echo $html;
            }
            ?>
        </ul>
    </form>

</body>

</html>
