<?php
session_start();
require_once "../includes/db.php";

if (!isset($_SESSION["user_id"])) {
    exit("로그인이 필요합니다. <a href='../login.php'>로그인하기</a>");
}

$userId = (int)$_SESSION["user_id"];
$postId = (int)($_POST["post_id"] ?? 0);
$action = $_POST["action"] ?? "";

if ($postId <= 0 || !in_array($action, ["apply", "cancel"], true)) {
    exit("잘못된 요청입니다.");
}

try {
    $pdo->beginTransaction();

    // 게시글 잠금: 동시에 신청해도 정원을 초과하지 않도록 처리
    $stmt = $pdo->prepare(
        "SELECT post_id, capacity, deadline
         FROM posts
         WHERE post_id = ?
         FOR UPDATE"
    );
    $stmt->execute([$postId]);
    $post = $stmt->fetch();

    if (!$post) {
        throw new Exception("게시글을 찾을 수 없습니다.");
    }

    if ($action === "apply") {

        // 마감 시간 확인
        if (strtotime($post["deadline"]) <= time()) {
            throw new Exception("모집 마감 시간이 지났습니다.");
        }

        // 현재 참여 인원 확인
        $stmt = $pdo->prepare(
            "SELECT COUNT(*)
             FROM participants
             WHERE post_id = ?"
        );
        $stmt->execute([$postId]);
        $currentPeople = (int)$stmt->fetchColumn();

        if ($currentPeople >= (int)$post["capacity"]) {
            throw new Exception("모집 정원이 마감되었습니다.");
        }

        // 참여 신청
        $stmt = $pdo->prepare(
            "INSERT INTO participants (post_id, user_id)
             VALUES (?, ?)"
        );
        $stmt->execute([$postId, $userId]);

        $message = "참여 신청이 완료되었습니다.";

    } else {

        // 참여 취소
        $stmt = $pdo->prepare(
            "DELETE FROM participants
             WHERE post_id = ? AND user_id = ?"
        );
        $stmt->execute([$postId, $userId]);

        if ($stmt->rowCount() === 0) {
            throw new Exception("참여 신청 내역이 없습니다.");
        }

        $message = "참여 신청을 취소했습니다.";
    }

    $pdo->commit();

    header(
        "Location: ../view.php?id=" . $postId .
        "&message=" . urlencode($message)
    );
    exit;

} catch (PDOException $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    if ($e->getCode() === "23000") {
        exit("이미 참여한 게시글입니다.");
    }

    exit("데이터 처리 중 오류가 발생했습니다.");

} catch (Exception $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    exit(htmlspecialchars($e->getMessage(), ENT_QUOTES, "UTF-8"));
}
?>