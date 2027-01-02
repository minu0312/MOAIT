<!DOCTYPE html>
<html lang=" "ko>
    <head>
        <meta charset = "UTF-8">
        <title>모아잇</title>
        <link rel="stylesheet" href="css/style.css">
        
    </head>
    <body>
        <div class="page">

            <aside class="sidebar">
                <a class ="logo" href="index.php">모아잇</a>    <!--로고-->

                <!--로그인 상자-->
                <div class = 'login-box'>    
                    <p>로그인하고<br>함께할 사람을 찾아보세요!</p>
                    <div class ="login-buttons">
                        <a class="dark" href = "login.php">로그인</a>
                        <a href="join.php">회원가입</a>
                    </div>
                </div>

                <!--왼쪽 바 메뉴들-->
                <nav class="menu">
                    <h2>카테고리</h2>
                    <button type="button" class="active" data-category="전체">
                        <svg viewBox="0 0 48 48"><path d="M8 12h32M8 24h32M8 36h32"/></svg>전체
                    </button>

                    <button type="button" data-category="스터디">
                        <svg viewBox="0 0 48 48"><path d="M24 13c-4-4-10-5-17-5v28c7 0 13 1 17 5 4-4 10-5 17-5V8c-7 0-13 1-17 5zM24 13v28"/></svg>스터디
                    </button>

                    <button type="button" data-category="공모전">
                        <svg viewBox="0 0 48 48"><path d="M14 7h20v13a10 10 0 0 1-20 0zM14 11H6v3a8 8 0 0 0 8 8M34 11h8v3a8 8 0 0 1-8 8M24 30v10M15 41h18"/></svg>공모전
                    </button>

                    <button type="button" data-category="기타">
                        <svg viewBox="0 0 48 48"><path d="M8 8h12v12H8zM28 8h12v12H28zM8 28h12v12H8zM34 28v12M28 34h12"/></svg>기타
                    </button>
                </nav>

            <!-- 마이페이지 -->
            <nav class="menu my">
                <a href="my.php">
                    <svg viewBox="0 0 48 48"><circle cx="24" cy="16" r="9"/><path d="M7 42c1-9 8-14 17-14s16 5 17 14"/></svg>마이페이지
                </a>
            </nav>

            </aside>
            
            
            <div class="content">

                <div class = "banner">
                    <div>
                        <h1>함께할 사람을 모으는 공간,</h1>
                    </div>
                    <a class = "write-button" href="write.php">모집 글 쓰기
                            <svg viewBox = "0 0 48 48">
                                <path d="M24 8v32M8 24h32"/>
                            </svg>
                    </a>
                </div>
                

                <main>

                    <div class = "list-top">
                        <h2 id="listTitle">전체 모집 글</h2>
                        <label><input type="checkbox" id="openOnly">모집 중만 보기</label>
                    </div>

                    

                    <div class = "cards">             <!--나중에 여긴 지우기-->
                        <a class="card" data-category="스터디" href="view.php">
                        <div class="card-row"><span>스터디</span><span class="state">모집 중</span></div>
                        <div class="title">정보처리기사 실기 같이 준비해요</div>
                        <div class="bar"><div style="width: 60%"></div></div>
                        <div class="card-row"><span>닉네임A</span><b>3 / 5명</b></div>
                    </a>

                     <a class="card done" data-category="공모전" href="view.php">
                        <div class="card-row"><span>공모전</span><span class="state">모집 완료</span></div>
                        <div class="title">영상 공모전 편집 맡아주실 분</div>
                        <div class="bar"><div style="width: 100%"></div></div>
                        <div class="card-row"><span>닉네임E</span><b>3 / 3명</b></div>
                    </a>

                    </div>

                </main>

            </div>

        </div>

    </body>
</html>
