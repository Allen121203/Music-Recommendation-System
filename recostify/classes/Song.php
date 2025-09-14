<?php
// File: classes/Song.php
class Song {
    private $db;
    public function __construct($db) { $this->db = $db; }

    public function getAll($sort='title', $order='ASC', $filter='') {
        // whitelist sort cols to avoid SQL injection
        $allowedCols = ['title','artist','album','genre','created_at','id'];
        $sort  = in_array($sort, $allowedCols, true) ? $sort : 'title';
        $order = strtoupper($order) === 'DESC' ? 'DESC' : 'ASC';

        $sql = "SELECT * FROM songs";
        $args = [];

        if ($filter) {
            $sql .= " WHERE title LIKE ? OR artist LIKE ? OR genre LIKE ?";
            $search = "%$filter%";
            $args = [$search, $search, $search];
        }

        $sql .= " ORDER BY $sort $order";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($args);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM songs WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function add($title, $artist, $album, $genre, $photo) {
        $stmt = $this->db->prepare("INSERT INTO songs (title, artist, album, genre, album_photo) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$title, $artist, $album, $genre, $photo]);
    }

    public function update($id, $title, $artist, $album, $genre, $photo) {
        $stmt = $this->db->prepare("UPDATE songs SET title=?, artist=?, album=?, genre=?, album_photo=? WHERE id=?");
        return $stmt->execute([$title, $artist, $album, $genre, $photo, $id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM songs WHERE id=?");
        return $stmt->execute([$id]);
    }
}
