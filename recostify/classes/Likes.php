<?php
// File: classes/Likes.php
class Likes {
    private $db;
    public function __construct($db) { $this->db = $db; }

    // Toggle like/unlike, input $liked: 1 = like, 0 = unlike
    public function rateSong(int $user_id, int $song_id, int $liked) {
        return $liked ? $this->likeSong($user_id, $song_id)
                      : $this->unlikeSong($user_id, $song_id);
    }

    public function likeSong(int $user_id, int $song_id): bool {
        try {
            $this->db->beginTransaction();

            // Insert only if not already liked
            $ins = $this->db->prepare("INSERT IGNORE INTO likes (user_id, song_id) VALUES (?, ?)");
            $ins->execute([$user_id, $song_id]);

            // Only increment if we inserted a new like row
            if ($ins->rowCount() === 1) {
                $up = $this->db->prepare("UPDATE songs SET likes = likes + 1 WHERE id = ?");
                $up->execute([$song_id]);
            } else {
                // optional: refresh timestamp if already liked
                $touch = $this->db->prepare("UPDATE likes SET created_at = CURRENT_TIMESTAMP WHERE user_id=? AND song_id=?");
                $touch->execute([$user_id, $song_id]);
            }

            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function unlikeSong(int $user_id, int $song_id): bool {
        try {
            $this->db->beginTransaction();

            // Delete only if it exists
            $del = $this->db->prepare("DELETE FROM likes WHERE user_id = ? AND song_id = ? LIMIT 1");
            $del->execute([$user_id, $song_id]);

            if ($del->rowCount() === 1) {
                $down = $this->db->prepare("UPDATE songs SET likes = CASE WHEN likes > 0 THEN likes - 1 ELSE 0 END WHERE id = ?");
                $down->execute([$song_id]);
            }

            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function isLiked(int $user_id, int $song_id): bool {
        $stmt = $this->db->prepare("SELECT 1 FROM likes WHERE user_id = ? AND song_id = ? LIMIT 1");
        $stmt->execute([$user_id, $song_id]);
        return (bool)$stmt->fetchColumn();
    }

    public function countLikes(int $song_id): int {
        $stmt = $this->db->prepare("SELECT likes FROM songs WHERE id = ?");
        $stmt->execute([$song_id]);
        return (int)$stmt->fetchColumn();
    }
}
