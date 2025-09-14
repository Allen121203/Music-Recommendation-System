<?php
// File: ajax/admin_actions.php
declare(strict_types=1);

header('Content-Type: application/json');

require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/session.php';
require_once '../classes/Admin.php';
require_once '../classes/Playlist.php';
require_once '../includes/functions.php';

// check if the user is logged in and has admin or superadmin role; otherwise, block access
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin','superadmin'], true)) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']); exit;
}

// get the requested actions from the POST data (default to empty if none provided)
$action   = $_POST['action'] ?? '';
// Create Admin and Playlist objects for performing operations
$admin    = new Admin($db);
$playlist = new Playlist($db);

// helps decode special characters
$decodeFields = static function(array &$row, array $fields): void {
    foreach ($fields as $f) {
        if (isset($row[$f])) $row[$f] = htmlspecialchars_decode((string)$row[$f], ENT_QUOTES);
    }
};

try {
    //conditions depends on what action 
    switch ($action) {
        //Retrieves all songs from the database.
        case 'list_songs': {
            $stmt = $db->prepare("
                SELECT
                    s.id, s.title, s.artist, s.album, s.genre, s.album_photo, s.created_at,
                    s.likes AS likes -- total like count
                FROM songs s
                ORDER BY s.created_at DESC
            ");
            $stmt->execute();
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
            foreach ($rows as &$row) $decodeFields($row, ['title','artist','album','genre']);
            unset($row);
            echo json_encode($rows);
            break;
        }

        //retrieves specific song by its ID.
        case 'get_song': {
            $id = (int)($_POST['id'] ?? 0);
            $stmt = $db->prepare("SELECT id, title, artist, album, genre, album_photo FROM songs WHERE id=? LIMIT 1");
            $stmt->execute([$id]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
            if ($row) $decodeFields($row, ['title','artist','album','genre']);
            echo json_encode($row);
            break;
        }

        case 'add_song': {
            $title  = trim((string)($_POST['title']  ?? ''));
            $artist = trim((string)($_POST['artist'] ?? ''));
            $album  = trim((string)($_POST['album']  ?? ''));
            $genre  = trim((string)($_POST['genre']  ?? ''));

            $photo = null;
            if (!empty($_FILES['album_photo']['name'])) {
                $photo = uploadPhoto($_FILES['album_photo']); // returns filename or default1.jpg
            }
            if (!$photo) $photo = 'default1.jpg';

            $ok = $admin->addSong($title, $artist, $album, $genre, $photo);
            echo json_encode(['success' => (bool)$ok]);
            break;
        }

        case 'update_song': {
            $id     = (int)($_POST['id']     ?? 0);
            $title  = trim((string)($_POST['title']  ?? ''));
            $artist = trim((string)($_POST['artist'] ?? ''));
            $album  = trim((string)($_POST['album']  ?? ''));
            $genre  = trim((string)($_POST['genre']  ?? ''));

            $photo = null;
            if (!empty($_FILES['album_photo']['name'])) {
                $photo = uploadPhoto($_FILES['album_photo']);
            }

            if ($photo) {
                $stmt = $db->prepare("UPDATE songs SET title=?, artist=?, album=?, genre=?, album_photo=? WHERE id=?");
                $ok = $stmt->execute([$title, $artist, $album, $genre, $photo, $id]);
            } else {
                $stmt = $db->prepare("UPDATE songs SET title=?, artist=?, album=?, genre=? WHERE id=?");
                $ok = $stmt->execute([$title, $artist, $album, $genre, $id]);
            }
            echo json_encode(['success' => (bool)$ok]);
            break;
        }

        case 'delete_song': {
            $ok = $admin->deleteSong((int)($_POST['id'] ?? 0));
            echo json_encode(['success' => (bool)$ok]);
            break;
        }

        case 'get_playlist_songs': {
            $pid = (int)($_POST['playlist_id'] ?? 0);
            if ($pid <= 0) { echo json_encode([]); break; }

            $stmt = $db->prepare("
                SELECT s.id, s.title, s.artist, s.genre, s.album_photo, s.created_at
                FROM playlist_songs ps
                JOIN songs s ON s.id = ps.song_id
                WHERE ps.playlist_id = ?
                ORDER BY s.created_at DESC
            ");
            $stmt->execute([$pid]);
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC) ?: []);
            break;
        }

        case 'list_playlists': {
            $stmt = $db->prepare("
                SELECT
                    p.id, p.name, p.created_at,
                    COALESCE(COUNT(ps.song_id), 0) AS song_count
                FROM playlists p
                LEFT JOIN playlist_songs ps ON ps.playlist_id = p.id
                WHERE p.is_recommended = 1
                GROUP BY p.id, p.name, p.created_at
                ORDER BY p.created_at DESC
            ");
            $stmt->execute();
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC) ?: []);
            break;
        }

        case 'add_playlist': {
            $name = clean((string)($_POST['name'] ?? ''));
            $ok = $admin->addPlaylist($name);
            echo json_encode(['success' => (bool)$ok]);
            break;
        }

        case 'remove_playlist': {
            $ok = $admin->removePlaylist((int)($_POST['id'] ?? 0));
            echo json_encode(['success' => (bool)$ok]);
            break;
        }

        case 'add_to_playlists': {
            $sid = (int)($_POST['song_id'] ?? 0);
            $pids = $_POST['playlist_ids'] ?? [];
            if ($sid <= 0 || !is_array($pids) || !count($pids)) {
                echo json_encode(['success' => false, 'error' => 'Bad params']); break;
            }

            $ok = true;
            $stmt = $db->prepare("INSERT IGNORE INTO playlist_songs (playlist_id, song_id) VALUES (?, ?)");
            foreach ($pids as $pid) {
                $pid = (int)$pid;
                if ($pid > 0) {
                    $ok = $ok && $stmt->execute([$pid, $sid]);
                }
            }
            echo json_encode(['success' => $ok]);
            break;
        }

        case 'remove_from_playlist': {
            $pid = (int)($_POST['playlist_id'] ?? 0);
            $sid = (int)($_POST['song_id'] ?? 0);
            if ($pid <= 0 || $sid <= 0) {
                echo json_encode(['success' => false, 'error' => 'Bad params']); break;
            }
            $deleted = $playlist->removeSong($pid, $sid);
            echo json_encode(['success' => $deleted > 0, 'deleted' => (int)$deleted]);
            break;
        }

        default:
            echo json_encode(['success' => false, 'error' => 'Unknown action']);
    }
} catch (Throwable $e) {
    echo json_encode(['success' => false, 'error' => 'Server error']);
}
