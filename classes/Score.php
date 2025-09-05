<?php
require_once __DIR__ . "/Database.php";

class Score {
    
    public static function getAllBestScores($user_id) {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare("SELECT level, best_score FROM scores_best WHERE user_id=?");
        $stmt->execute([$user_id]);
        $map = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $map[(int)$row['level']] = (int)$row['best_score'];
        }
        return $map;
        }

    public static function getBestScore($user_id, $level) {
        $pdo = Database::getInstance();
        $st = $pdo->prepare("SELECT best_score FROM scores_best WHERE user_id=? AND level=?");
        $st->execute([$user_id, $level]);
        return (int)($st->fetchColumn() ?: 0);
    }

    public static function saveBestScore($user_id, $level, $score) {
        $pdo = Database::getInstance();
        $st = $pdo->prepare("INSERT INTO scores_best (user_id, level, best_score) 
                             VALUES (?, ?, ?)
                             ON DUPLICATE KEY UPDATE best_score=GREATEST(best_score, VALUES(best_score))");
        $st->execute([$user_id, $level, $score]);
    }

    public static function getRanking($limit = 100) {
        $pdo = Database::getInstance();
        $sql = "
            SELECT u.id, u.username, u.max_level,
                COALESCE(sb.best_score,0) AS score_on_max,
                COALESCE(sb.updated_at,NULL) AS score_updated_at
            FROM users u
            LEFT JOIN scores_best sb
            ON sb.user_id = u.id
            AND sb.level = u.max_level
            ORDER BY u.max_level DESC, score_on_max DESC, u.username ASC
            LIMIT :lim";
        $st = $pdo->prepare($sql);
        $st->bindValue(":lim", $limit, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }


}
