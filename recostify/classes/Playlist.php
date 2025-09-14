<?php
// File: classes/Playlist.php
class Playlist {
    private $db;
    public function __construct($db) { $this->db = $db; }

    public function create($user_id, $name, $is_recommended = 0) {
        $stmt = $this->db->prepare("INSERT INTO playlists (user_id, name, is_recommended) VALUES (?, ?, ?)");
        return $stmt->execute([$user_id, $name, $is_recommended]);
    }

    public function getUserPlaylists($user_id) {
        $stmt = $this->db->prepare("SELECT * FROM playlists WHERE user_id=?");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRecommendedPlaylists() {
        return $this->db->query("SELECT * FROM playlists WHERE is_recommended=1")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addSong($playlist_id, $song_id) {
        $stmt = $this->db->prepare("INSERT IGNORE INTO playlist_songs (playlist_id, song_id) VALUES (?, ?)");
        return $stmt->execute([$playlist_id, $song_id]);
    }

    public function removeSong($playlist_id, $song_id) {
        $stmt = $this->db->prepare("DELETE FROM playlist_songs WHERE playlist_id=? AND song_id=? LIMIT 1");
        $stmt->execute([$playlist_id, $song_id]);
        return $stmt->rowCount();
    }

    public function deletePlaylist($id) {
        $stmt = $this->db->prepare("DELETE FROM playlists WHERE id=?");
        return $stmt->execute([$id]);
    }
}
