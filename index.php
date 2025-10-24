<?php
require_once __DIR__ . "/src/tmdb_service.php";
use Tmdb\Tmdb;
function printUsage()
{
    echo "  ____TMDB CLI____\n";
    echo "  Usage: php index.php --type \"playing\" -> currently in theatres\n";
    echo "  Usage: php index.php --type \"popular\" -> ordered by popularity\n";
    echo "  Usage: php index.php --type \"top\" -> ordered by rating\n";
    echo "  Usage: php index.php --type \"upcoming\" -> being released soon\n";
    echo "\n";
}
$tmdb = new Tmdb();
if ($argc === 3) {
    $cmd = $argv[1];
    $query = $argv[2];
    if (substr($cmd, 0, 2) === '--') {
        $cmd = substr($cmd, 2);
        switch (strtolower($query)) {
            case "playing":
                echo $query . " movies:\n";
                $type = "now_playing";
                $result = $tmdb->getMovies($type);
                $movies = $tmdb->getMovies($type);
                foreach ($movies as $movie) {
                    echo "- " . $movie['title'] . " (" . $movie['release_date'] . ")\n";
                }
                break;
            case "popular":
                echo $query . " movies:\n";
                $result = $tmdb->getMovies($query);
                $movies = $tmdb->getMovies($type);
                foreach ($movies as $movie) {
                    echo "- " . $movie['title'] . " (" . $movie['release_date'] . ")\n";
                }
                break;
            case "top":
                echo $query . " movies:\n";
                $type = "top_rated";
                $result = $tmdb->getMovies($type);
                $movies = $tmdb->getMovies($type);
                foreach ($movies as $movie) {
                    echo "- " . $movie['title'] . " (" . $movie['release_date'] . ")\n";
                }
                break;
            case "upcoming":
                echo $query . " movies:\n";
                $result = $tmdb->getMovies($query);
                $movies = $tmdb->getMovies($type);
                foreach ($movies as $movie) {
                    echo "- " . $movie['title'] . " (" . $movie['release_date'] . ")\n";
                }
                break;
            default:
                echo "Unknown type: $query\n";
                printUsage();
                break;
        }
    }
} else {
    printUsage();
}
