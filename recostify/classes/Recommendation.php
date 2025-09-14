<?php
// File: classes/Recommendation.php
class Recommendation {
    private $db;
    public function __construct($db) { $this->db = $db; }

    // Simple, fast: recommend popular songs by total likes (fallback to random if none)
    public function recommendSongs(int $user_id): array {
        $sql = "
            SELECT id, title, artist, album, genre, album_photo, created_at, likes
            FROM songs
            ORDER BY likes DESC, created_at DESC
            LIMIT 24
        ";
        $rows = $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        if ($rows) return $rows;

        return $this->db->query("SELECT * FROM songs ORDER BY RAND() LIMIT 24")->fetchAll(PDO::FETCH_ASSOC);
    }

    // Admin curated playlists
    public function recommendPlaylists(int $userId): array {
        $stmt = $this->db->prepare("
            SELECT p.id, p.name, p.created_at, COUNT(ps.song_id) AS song_count
            FROM playlists p
            LEFT JOIN playlist_songs ps ON p.id = ps.playlist_id
            WHERE p.is_recommended = 1
            GROUP BY p.id, p.name, p.created_at
            ORDER BY RAND() LIMIT 6
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
