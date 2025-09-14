<?php
// File: ajax/user_actions.php
declare(strict_types=1);

header('Content-Type: application/json');

require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/session.php';
require_once '../classes/User.php';
require_once '../classes/Song.php';
require_once '../classes/Playlist.php';
require_once '../classes/Likes.php';
require_once '../classes/Recommendation.php';
require_once '../includes/functions.php';

$action = $_POST['action'] ?? '';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']); exit;
}

switch ($action) {
    case 'rate_song': { // like/unlike
        $likes  = new Likes($db);
        $userId = (int)$_SESSION['user_id'];
        $songId = (int)($_POST['song_id'] ?? 0);
        $val    = (int)($_POST['rating']  ?? 0); // 1 = like, 0 = unlike
        $res    = $songId > 0 ? $likes->rateSong($userId, $songId, $val) : false;
        echo json_encode(['success' => (bool)$res]);
        break;
    }

    case 'add_to_playlist': {
        $pl      = new Playlist($db);
        $songId  = (int)($_POST['song_id'] ?? 0);
        $ids     = $_POST['playlist_ids'] ?? [];
        if (!is_array($ids) || $songId <= 0) { echo json_encode(['success' => false]); break; }

        foreach ($ids as $pid) {
            $pid = (int)$pid;
            if ($pid > 0) $pl->addSong($pid, $songId);
        }
        echo json_encode(['success' => true]);
        break;
    }

    case 'remove_from_playlist': {
        $pl  = new Playlist($db);
        $pid = (int)($_POST['playlist_id'] ?? 0);
        $sid = (int)($_POST['song_id'] ?? 0);
        $res = ($pid > 0 && $sid > 0) ? $pl->removeSong($pid, $sid) : 0;
        echo json_encode(['success' => $res > 0]);
        break;
    }

    case 'create_playlist': {
        $pl   = new Playlist($db);
        $name = trim((string)($_POST['name'] ?? ''));
        if ($name === '') { echo json_encode(['success' => false]); break; }
        $res = $pl->create((int)$_SESSION['user_id'], $name, 0);
        echo json_encode(['success' => (bool)$res]);
        break;
    }

    case 'recommendations': {
        $rec       = new Recommendation($db);
        $userId    = (int)$_SESSION['user_id'];
        $songs     = $rec->recommendSongs($userId);      // includes songs.created_at + likes
        $playlists = $rec->recommendPlaylists($userId);  // includes p.created_at

        // Mark liked songs for this user
        $stmtLiked = $db->prepare("SELECT song_id FROM likes WHERE user_id=?");
        $stmtLiked->execute([$userId]);
        $likedSet = array_flip(array_column($stmtLiked->fetchAll(PDO::FETCH_ASSOC) ?: [], 'song_id'));

        foreach ($songs as &$s) { $s['liked'] = isset($likedSet[$s['id']]) ? 1 : 0; }
        unset($s);

        echo json_encode(['songs' => $songs, 'playlists' => $playlists]);
        break;
    }

    case 'delete_playlist': {
        $stmt = $db->prepare("DELETE FROM playlists WHERE id=? AND user_id=?");
        $res  = $stmt->execute([(int)($_POST['id'] ?? 0), (int)$_SESSION['user_id']]);
        echo json_encode(['success' => (bool)$res]);
        break;
    }

    case 'save_playlist': {
        $pid  = (int)($_POST['playlist_id'] ?? 0);
        if ($pid <= 0) { echo json_encode(['success'=>false]); break; }

        $stmt = $db->prepare("SELECT * FROM playlists WHERE id=? AND is_recommended=1");
        $stmt->execute([$pid]);
        $pl = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$pl) { echo json_encode(['success'=>false]); break; }

        $stmt2 = $db->prepare("INSERT INTO playlists (user_id, name, is_recommended) VALUES (?, ?, 0)");
        $stmt2->execute([(int)$_SESSION['user_id'], $pl['name']]);
        $newId = (int)$db->lastInsertId();

        $stmt3 = $db->prepare("
            INSERT INTO playlist_songs (playlist_id, song_id)
            SELECT ?, song_id FROM playlist_songs WHERE playlist_id=?
        ");
        $stmt3->execute([$newId, $pid]);

        echo json_encode(['success'=>true]);
        break;
    }

    case 'get_user_playlists': {
        $stmt = $db->prepare("
            SELECT p.id, p.name, p.created_at, COUNT(ps.song_id) AS song_count
            FROM playlists p
            LEFT JOIN playlist_songs ps ON p.id = ps.playlist_id
            WHERE p.user_id = ?
            GROUP BY p.id, p.name, p.created_at
        ");
        $stmt->execute([(int)$_SESSION['user_id']]);
        $playlists = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

        $cleanPlaylists = array_map(static function ($pl) {
            return [
                'id'         => (int)$pl['id'],
                'name'       => $pl['name'],
                'song_count' => (int)$pl['song_count'],
                'created_at' => $pl['created_at'],
            ];
        }, $playlists);

        echo json_encode($cleanPlaylists);
        break;
    }

    case 'get_songs': {
        $userId = (int)$_SESSION['user_id'];
        $q      = isset($_POST['query']) && $_POST['query'] !== '' ? "%".(string)$_POST['query']."%" : "%%";

        $stmt = $db->prepare("
            SELECT
                s.id, s.title, s.artist, s.genre, s.album_photo, s.created_at,
                s.likes AS likes, -- total like count
                EXISTS (
                    SELECT 1 FROM likes l
                    WHERE l.user_id = ? AND l.song_id = s.id
                ) AS liked
            FROM songs s
            WHERE s.title LIKE ? OR s.genre LIKE ? OR s.artist LIKE ?
        ");
        $stmt->execute([$userId, $q, $q, $q]);

        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC) ?: []);
        break;
    }

    case 'get_playlist_songs': {
        $pid = (int)($_POST['playlist_id'] ?? 0);
        if ($pid <= 0) { http_response_code(400); echo json_encode([]); break; }

        // Access check: allow owner or recommended
        $stmt = $db->prepare("SELECT id, user_id, is_recommended FROM playlists WHERE id = ?");
        $stmt->execute([$pid]);
        $pl = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$pl || ((int)$pl['user_id'] !== (int)$_SESSION['user_id'] && (int)$pl['is_recommended'] !== 1)) {
            http_response_code(403); echo json_encode([]); break;
        }

        // prefer ps.created_at; fallback to s.created_at if column missing
        $column = "ps.created_at";
        try { $db->query("SELECT ps.created_at FROM playlist_songs ps LIMIT 1"); }
        catch (Throwable $e) { $column = "s.created_at"; }

        $sql = "
            SELECT DISTINCT
                s.id, s.title, s.artist, s.genre, s.album_photo,
                s.likes AS likes, -- total like count
                EXISTS (SELECT 1 FROM likes l WHERE l.user_id=? AND l.song_id=s.id) AS liked,
                $column AS added_at
            FROM playlist_songs ps
            JOIN songs s ON s.id = ps.song_id
            WHERE ps.playlist_id = ?
            ORDER BY s.title ASC
        ";
        $stmt2 = $db->prepare($sql);
        $stmt2->execute([(int)$_SESSION['user_id'], $pid]);
        echo json_encode($stmt2->fetchAll(PDO::FETCH_ASSOC) ?: []);
        break;
    }

    case 'get_liked_songs': {
        $stmt = $db->prepare("
            SELECT DISTINCT
                s.id, s.title, s.artist, s.genre, s.album_photo,
                s.likes AS likes,
                1 AS liked,
                l.created_at AS liked_at
            FROM likes l
            JOIN songs s ON s.id = l.song_id
            WHERE l.user_id = ?
            ORDER BY s.title ASC
        ");
        $stmt->execute([(int)$_SESSION['user_id']]);
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC) ?: []);
        break;
    }

    default:
        echo json_encode(['success' => false, 'error' => 'Unknown action']);
}
