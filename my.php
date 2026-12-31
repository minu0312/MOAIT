<?php
session_start();
require_once "includes/db.php";

if (!isset($_SESSION["user_id"])) {
    exit("로그인이 필요합니다. <a href='login.php'>로그인하기</a>");
}

$userId = (int)$_SESSION["user_id"];

// 내가 참여한 게시글 조회
$stmt = $pdo->prepare(
    "SELECT
        p.post_id,
        p.category,
        p.title,
        p.content,
        p.capacity,
        p.deadline,
        u.nickname,
        (SELECT COUNT(*)
         FROM participants pt2
         WHERE pt2.post_id = p.post_id) AS current_people
     FROM participants pt
     JOIN posts p ON pt.post_id = p.post_id
     JOIN users u ON p.user_id = u.user_id
     WHERE pt.user_id = ?
     ORDER BY p.post_id DESC"
);

$stmt->execute([$userId]);
$myPosts = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>내가 참여한 글 - 모아잇</title>

    <link rel="stylesheet" href="css/style.css">

    <style>
        body {
            background: #fff0dc;
            color: #44251b;
            font-family: Arial, sans-serif;
        }

        main {
            max-width: 900px;
            margin: 40px auto;
            padding: 30px;
        }

        .post-card {
            background: #fffaf0;
            padding: 25px;
            margin-bottom: 20px;
            border-radius: 18px;
        }

        .post-card a {
            color: #44251b;
            font-weight: bold;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            background: #ffdbb2;
            border-radius: 20px;
        }
    </style>
</head>

<body>

<header>
    <h1>모아잇</h1>
    <a href="index.php">홈으로</a>
    <a href="logout.php">로그아웃</a>
</header>

<main>

    <h2>내가 참여한 글</h2>

    <p>
        <?php
        echo htmlspecialchars(
            $_SESSION["nickname"] ?? "회원",
            ENT_QUOTES,
            "UTF-8"
        );
        ?> 님의 참여 내역입니다.
    </p>

    <?php if (count($myPosts) === 0): ?>

        <p>아직 참여한 모집글이 없습니다.</p>

    <?php else: ?>

        <?php foreach ($myPosts as $post): ?>

            <?php
            $currentPeople = (int)$post["current_people"];
            $capacity = (int)$post["capacity"];

            $isClosed =
                $currentPeople >= $capacity ||
                strtotime($post["deadline"]) <= time();
            ?>

            <div class="post-card">

                <p>
                    <?php echo htmlspecialchars($post["category"]); ?>
                </p>

                <h3>
                    <?php echo htmlspecialchars($post["title"]); ?>
                </h3>

                <p>
                    작성자:
                    <?php echo htmlspecialchars($post["nickname"]); ?>
                </p>

                <p>
                    참여 인원:
                    <?php echo $currentPeople; ?>
                    /
                    <?php echo $capacity; ?>명
                </p>

                <p>
                    마감 날짜:
                    <?php echo htmlspecialchars($post["deadline"]); ?>
                </p>

                <p>
                    <span class="status">
                        <?php echo $isClosed ? "모집 완료" : "모집 중"; ?>
                    </span>
                </p>

                <a href="view.php?id=<?php echo (int)$post["post_id"]; ?>">
                    게시글 상세 보기
                </a>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</main>

</body>
</html>