<?php
// File: classes/Admin.php
class Admin {
    private $db;
    public function __construct($db) { $this->db = $db; }

    public function addSong($title, $artist, $album, $genre, $photo) {
        $stmt = $this->db->prepare("INSERT INTO songs (title, artist, album, genre, album_photo) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$title, $artist, $album, $genre, $photo]);
    }

    public function deleteSong($id) {
        $stmt = $this->db->prepare("DELETE FROM songs WHERE id=?");
        return $stmt->execute([$id]);
    }

    public function addPlaylist($name) {
        $stmt = $this->db->prepare("INSERT INTO playlists (user_id, name, is_recommended) VALUES (NULL, ?, 1)");
        return $stmt->execute([$name]);
    }

    public function removePlaylist($id) {
        $stmt = $this->db->prepare("DELETE FROM playlists WHERE id=?");
        return $stmt->execute([$id]);
    }
}
