<?php

declare(strict_types=1);

namespace app\models;

/**
 * Statyczne dane demonstracyjne dla wszystkich stron serwisu.
 * Brak bazy danych — wszystko trzymane w jednej tablicy, żeby każda
 * strona (Główna, watch, Shorts, Subskrypcje, Historia, Playlisty...)
 * korzystała z tych samych, spójnych danych.
 */
class VideoRepository
{
    private const VIDEO_BASE = 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/';

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function all(): array
    {
        $base = self::VIDEO_BASE;

        $videos = [
            1 => ['id' => 1, 'title' => 'Jak nauczyć się PHP w 30 dni', 'channel' => 'CodeSchool', 'views' => '245 tys. wyświetleń', 'time' => '2 dni temu', 'duration' => '12:45', 'seed' => 'video1', 'category' => 'edukacja', 'description' => 'Kompletny plan nauki PHP od podstaw do poziomu, w którym możesz budować własne projekty. W tym odcinku pokazuję strukturę 30-dniowego planu i pierwsze kroki.', 'video' => $base . 'ForBiggerBlazes.mp4'],
            2 => ['id' => 2, 'title' => 'Recenzja nowego laptopa 2026', 'channel' => 'TechReview', 'views' => '89 tys. wyświetleń', 'time' => '5 godzin temu', 'duration' => '18:20', 'seed' => 'video2', 'category' => 'technologia', 'description' => 'Szczegółowa recenzja najnowszego laptopa: wydajność, ekran, bateria i czy warto go kupić w 2026 roku.', 'video' => $base . 'VolkswagenGTIReview.mp4'],
            3 => ['id' => 3, 'title' => 'Gotujemy makaron carbonara', 'channel' => 'KuchniaPro', 'views' => '1,2 mln wyświetleń', 'time' => '3 tygodnie temu', 'duration' => '08:14', 'seed' => 'video3', 'category' => 'gotowanie', 'description' => 'Klasyczny przepis na carbonara krok po kroku — bez śmietany, tak jak robi się to we Włoszech.', 'video' => $base . 'ForBiggerFun.mp4'],
            4 => ['id' => 4, 'title' => 'Podróż po Japonii', 'channel' => 'TravelVibes', 'views' => '567 tys. wyświetleń', 'time' => '1 miesiąc temu', 'duration' => '24:03', 'seed' => 'video4', 'category' => 'podróże', 'description' => 'Dwa tygodnie w Japonii — Tokio, Kioto i Osaka. Najciekawsze miejsca, jedzenie i wskazówki dla podróżujących.', 'video' => $base . 'TearsOfSteel.mp4'],
            5 => ['id' => 5, 'title' => 'Trening dla początkujących', 'channel' => 'FitLife', 'views' => '312 tys. wyświetleń', 'time' => '4 dni temu', 'duration' => '15:30', 'seed' => 'video5', 'category' => 'fitness', 'description' => 'Prosty, 20-minutowy trening dla osób zaczynających swoją przygodę z aktywnością fizyczną. Bez sprzętu.', 'video' => $base . 'ForBiggerJoyrides.mp4'],
            6 => ['id' => 6, 'title' => 'Historia starożytnego Rzymu', 'channel' => 'HistoryHub', 'views' => '890 tys. wyświetleń', 'time' => '2 tygodnie temu', 'duration' => '32:10', 'seed' => 'video6', 'category' => 'historia', 'description' => 'Od założenia miasta po upadek cesarstwa — skondensowana historia starożytnego Rzymu w jednym odcinku.', 'video' => $base . 'ElephantsDream.mp4'],
            7 => ['id' => 7, 'title' => 'Recenzja nowej karty graficznej', 'channel' => 'TechReview', 'views' => '156 tys. wyświetleń', 'time' => '1 dzień temu', 'duration' => '20:45', 'seed' => 'video7', 'category' => 'technologia', 'description' => 'Testy wydajności nowej karty graficznej w najpopularniejszych grach oraz w pracy kreatywnej.', 'video' => $base . 'SubaruOutbackOnStreetAndDirt.mp4'],
            8 => ['id' => 8, 'title' => 'Lekcja gitary dla początkujących', 'channel' => 'MusicSchool', 'views' => '423 tys. wyświetleń', 'time' => '1 tydzień temu', 'duration' => '10:12', 'seed' => 'video8', 'category' => 'muzyka', 'description' => 'Pierwsze akordy, sposób trzymania gitary i pierwsza prosta piosenka do zagrania już dziś.', 'video' => $base . 'Sintel.mp4'],
            9 => ['id' => 9, 'title' => 'Jak zbudować własną stronę w Yii2', 'channel' => 'CodeSchool', 'views' => '78 tys. wyświetleń', 'time' => '3 dni temu', 'duration' => '22:18', 'seed' => 'video9', 'category' => 'edukacja', 'description' => 'Wprowadzenie do frameworku Yii2 — struktura projektu, kontrolery, widoki i pierwsze zapytania do bazy danych.', 'video' => $base . 'BigBuckBunny.mp4'],
            10 => ['id' => 10, 'title' => 'Test smartfona średniej półki', 'channel' => 'TechReview', 'views' => '201 tys. wyświetleń', 'time' => '6 dni temu', 'duration' => '14:52', 'seed' => 'video10', 'category' => 'technologia', 'description' => 'Czy tani smartfon może zaskoczyć? Sprawdzamy aparat, ekran i wydajność w codziennym użytkowaniu.', 'video' => $base . 'WeAreGoingOnBullrun.mp4'],
            11 => ['id' => 11, 'title' => 'Przepis na domowe pierogi', 'channel' => 'KuchniaPro', 'views' => '650 tys. wyświetleń', 'time' => '2 miesiące temu', 'duration' => '16:40', 'seed' => 'video11', 'category' => 'gotowanie', 'description' => 'Ciasto, farsz i lepienie — wszystko, co trzeba wiedzieć, żeby zrobić pierogi jak u babci.', 'video' => $base . 'ForBiggerEscapes.mp4'],
            12 => ['id' => 12, 'title' => 'Zwiedzamy Islandię', 'channel' => 'TravelVibes', 'views' => '389 tys. wyświetleń', 'time' => '3 tygodnie temu', 'duration' => '28:55', 'seed' => 'video12', 'category' => 'podróże', 'description' => 'Wodospady, gorące źródła i zorza polarna — tydzień objazdu po Islandii.', 'video' => $base . 'ForBiggerMeltdowns.mp4'],
            13 => ['id' => 13, 'title' => 'Trening siłowy w domu', 'channel' => 'FitLife', 'views' => '198 tys. wyświetleń', 'time' => '5 dni temu', 'duration' => '19:05', 'seed' => 'video13', 'category' => 'fitness', 'description' => 'Pełny trening siłowy bez wyjścia z domu — potrzebujesz tylko maty i odrobiny miejsca.', 'video' => $base . 'BigBuckBunny.mp4'],
            14 => ['id' => 14, 'title' => 'Wielka Rewolucja Francuska w skrócie', 'channel' => 'HistoryHub', 'views' => '445 tys. wyświetleń', 'time' => '1 miesiąc temu', 'duration' => '26:33', 'seed' => 'video14', 'category' => 'historia', 'description' => 'Przyczyny, przebieg i skutki Rewolucji Francuskiej — najważniejsze wydarzenia w jednym materiale.', 'video' => $base . 'ElephantsDream.mp4'],
            15 => ['id' => 15, 'title' => 'Jak grać solówki na gitarze', 'channel' => 'MusicSchool', 'views' => '267 tys. wyświetleń', 'time' => '2 tygodnie temu', 'duration' => '13:27', 'seed' => 'video15', 'category' => 'muzyka', 'description' => 'Podstawy improwizacji gitarowej — skale pentatoniczne i pierwsze proste solówki.', 'video' => $base . 'Sintel.mp4'],
            16 => ['id' => 16, 'title' => 'Najlepsze dodatki do VS Code', 'channel' => 'CodeSchool', 'views' => '134 tys. wyświetleń', 'time' => '4 dni temu', 'duration' => '11:58', 'seed' => 'video16', 'category' => 'edukacja', 'description' => 'Rozszerzenia, które przyspieszą Twoją codzienną pracę w VS Code — od formatowania po AI.', 'video' => $base . 'ForBiggerBlazes.mp4'],
        ];

        foreach ($videos as $id => &$video) {
            $video['likes'] = self::baseLikes($id);
            $video['dislikes'] = self::baseDislikes($id);
        }
        unset($video);

        return $videos;
    }

    /**
     * Deterministyczna, "stabilna" liczba polubień dla danego id (bez losowości przy każdym odświeżeniu).
     */
    public static function baseLikes(int $id): int
    {
        return 500 + (int) (crc32('likes-' . $id) % 49500);
    }

    /**
     * Deterministyczna liczba "nie lubię tego" dla danego id.
     */
    public static function baseDislikes(int $id): int
    {
        return 5 + (int) (crc32('dislikes-' . $id) % 795);
    }

    public static function findById(int $id): ?array
    {
        return self::all()[$id] ?? null;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function search(string $query): array
    {
        $query = mb_strtolower(trim($query));
        if ($query === '') {
            return [];
        }

        return array_filter(self::all(), static function (array $video) use ($query): bool {
            return str_contains(mb_strtolower($video['title']), $query)
                || str_contains(mb_strtolower($video['channel']), $query)
                || str_contains(mb_strtolower($video['category']), $query);
        });
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function related(int $id, int $limit = 8): array
    {
        $current = self::findById($id);
        $all = self::all();
        unset($all[$id]);

        if ($current !== null) {
            usort($all, static function (array $a, array $b) use ($current): int {
                $aSame = $a['category'] === $current['category'] ? 0 : 1;
                $bSame = $b['category'] === $current['category'] ? 0 : 1;
                return $aSame <=> $bSame;
            });
        }

        return array_slice($all, 0, $limit);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function byIds(array $ids): array
    {
        $all = self::all();
        $result = [];
        foreach ($ids as $id) {
            if (isset($all[$id])) {
                $result[] = $all[$id];
            }
        }

        return $result;
    }

    /**
     * @return array<int, string> unikalne nazwy kanałów
     */
    public static function channels(): array
    {
        $names = array_unique(array_column(self::all(), 'channel'));
        sort($names);

        return $names;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function byChannel(string $channel): array
    {
        return array_values(array_filter(self::all(), static fn (array $v): bool => $v['channel'] === $channel));
    }

    public static function avatar(string $name): array
    {
        $colors = ['#FF6B6B', '#4ECDC4', '#45AAF2', '#FFA502', '#A55EEA', '#26DE81', '#FD79A8', '#FDCB6E'];
        $sum = array_sum(array_map('ord', str_split($name)));

        return [
            'color' => $colors[$sum % count($colors)],
            'letter' => mb_strtoupper(mb_substr($name, 0, 1)),
        ];
    }
}
