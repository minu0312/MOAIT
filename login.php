<?php
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $userId = $_POST["user_id"] ?? "";
    $password = $_POST["password"] ?? "";

    // 테스트용 계정
    if ($userId === "test" && $password === "1234") {

        $_SESSION["user_id"] = 1;
        $_SESSION["nickname"] = "테스트회원";

        header("Location: index.php");
        exit;

    } else {
        $error = "아이디 또는 비밀번호가 틀렸습니다.";
    }
}
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>로그인 - MOAIT</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f5f7;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .login-box {
            background: white;
            width: 320px;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px #0001;
        }

        h1, p {
            text-align: center;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 12px;
            background: #333;
            color: white;
            border: none;
            cursor: pointer;
        }

        .error {
            color: red;
            text-align: center;
        }
    </style>
</head>

<body>

<div class="login-box">

    <h1>MOAIT</h1>
    <p>로그인 테스트</p>

    <?php if ($error): ?>
        <p class="error">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <input
            type="text"
            name="user_id"
            placeholder="아이디"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="비밀번호"
            required
        >

        <button type="submit">로그인</button>

    </form>

</div>

</body>
</html>
