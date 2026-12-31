<?php
session_start();
require_once "includes/db.php";

$postId = (int)($_GET["id"] ?? 0);

if ($postId <= 0) {
    exit("잘못된 게시글 번호입니다.");
}

// 게시글 및 작성자 조회
$stmt = $pdo->prepare(
    "SELECT
        p.*,
        u.nickname,
        (SELECT COUNT(*)
         FROM participants pt
         WHERE pt.post_id = p.post_id) AS current_people
     FROM posts p
     JOIN users u ON p.user_id = u.user_id
     WHERE p.post_id = ?"
);

$stmt->execute([$postId]);
$post = $stmt->fetch();

if (!$post) {
    exit("게시글을 찾을 수 없습니다.");
}

$currentPeople = (int)$post["current_people"];
$capacity = (int)$post["capacity"];

$isLoggedIn = isset($_SESSION["user_id"]);
$isApplied = false;

if ($isLoggedIn) {
    $stmt = $pdo->prepare(
        "SELECT COUNT(*)
         FROM participants
         WHERE post_id = ? AND user_id = ?"
    );

    $stmt->execute([
        $postId,
        (int)$_SESSION["user_id"]
    ]);

    $isApplied = (int)$stmt->fetchColumn() > 0;
}

$isExpired = strtotime($post["deadline"]) <= time();
$isFull = $currentPeople >= $capacity;
$isClosed = $isExpired || $isFull;

?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>모집글 상세 - 모아잇</title>

    <link rel="stylesheet" href="css/style.css">

    <style>
        body {
            background: #fff0dc;
            color: #44251b;
            font-family: Arial, sans-serif;
        }

        main {
            max-width: 800px;
            margin: 50px auto;
            padding: 30px;
            background: #fffaf0;
            border-radius: 20px;
        }

        .info {
            margin: 15px 0;
        }

        button {
            padding: 12px 25px;
            border: none;
            border-radius: 10px;
            background: #44251b;
            color: white;
            cursor: pointer;
        }

        .message {
            color: #e87932;
            font-weight: bold;
        }
    </style>
</head>

<body>

<header>
    <h1>모아잇</h1>
    <a href="index.php">홈으로</a>
    <a href="my.php">마이페이지</a>
</header>

<main>

    <p><?php echo htmlspecialchars($post["category"]); ?></p>

    <h2><?php echo htmlspecialchars($post["title"]); ?></h2>

    <p class="info">
        작성자:
        <?php echo htmlspecialchars($post["nickname"]); ?>
    </p>

    <hr>

    <p>
        <?php
        echo nl2br(
            htmlspecialchars($post["content"], ENT_QUOTES, "UTF-8")
        );
        ?>
    </p>

    <hr>

    <h3>모집 현황</h3>

    <p class="info">
        참여 인원:
        <strong>
            <?php echo $currentPeople; ?> /
            <?php echo $capacity; ?>명
        </strong>
    </p>

    <p class="info">
        마감 날짜:
        <?php echo htmlspecialchars($post["deadline"]); ?>
    </p>

    <p class="info">
        모집 상태:
        <?php if ($isClosed): ?>
            <strong>모집 완료</strong>
        <?php else: ?>
            <strong>모집 중</strong>
        <?php endif; ?>
    </p>

    <?php if (isset($_GET["message"])): ?>
        <p class="message">
            <?php
            echo htmlspecialchars(
                $_GET["message"],
                ENT_QUOTES,
                "UTF-8"
            );
            ?>
        </p>
    <?php endif; ?>

    <?php if (!$isLoggedIn): ?>

        <p>참여하려면 로그인이 필요합니다.</p>
        <a href="login.php">로그인하기</a>

    <?php elseif ($isApplied): ?>

        <form action="process/apply_process.php" method="POST">
            <input type="hidden" name="post_id"
                   value="<?php echo $postId; ?>">

            <input type="hidden" name="action" value="cancel">

            <button type="submit">참여 취소</button>
        </form>

    <?php elseif (!$isClosed): ?>

        <form action="process/apply_process.php" method="POST">
            <input type="hidden" name="post_id"
                   value="<?php echo $postId; ?>">

            <input type="hidden" name="action" value="apply">

            <button type="submit">참여 신청</button>
        </form>

    <?php else: ?>

        <p>모집이 마감되었습니다.</p>

    <?php endif; ?>

</main>

</body>
</html>