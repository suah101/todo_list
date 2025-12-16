<?php
// 데이터 파일 경로
$jsonFile = 'tasks.json';

// 초기 데이터 로드
$tasks = [];
if (file_exists($jsonFile)) {
    $jsonContent = file_get_contents($jsonFile);
    $tasks = json_decode($jsonContent, true) ?? [];
}

// POST 요청 처리 (추가, 삭제, 상태변경)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 1. 할 일 추가
    if (isset($_POST['task']) && !empty(trim($_POST['task']))) {
        $newTask = [
            'name' => htmlspecialchars($_POST['task']),
            'completed' => false
        ];
        $tasks[] = $newTask;
    }

    // 2. 삭제
    if (isset($_POST['delete'])) {
        $index = $_POST['delete'];
        array_splice($tasks, $index, 1);
    }

    // 3. 완료 상태 토글
    if (isset($_POST['toggle'])) {
        $index = $_POST['toggle'];
        $tasks[$index]['completed'] = !$tasks[$index]['completed'];
    }

    // 변경된 데이터 저장
    file_put_contents($jsonFile, json_encode($tasks, JSON_PRETTY_PRINT));
    
    // 페이지 새로고침 (중복 제출 방지)
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Simple To-Do</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>📝 오늘의 할 일</h2>

    <form method="POST" class="input-group">
        <input type="text" name="task" placeholder="할 일을 입력하세요..." required>
        <button type="submit" class="btn-add">추가</button>
    </form>

    <ul>
        <?php foreach ($tasks as $index => $task): ?>
            <li class="<?= $task['completed'] ? 'completed' : '' ?>">
                <span class="task-name">
                    <?= $task['name'] ?>
                </span>
                <div class="actions">
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="toggle" value="<?= $index ?>">
                        <button type="submit" class="btn-check">
                            <?= $task['completed'] ? '취소' : '완료' ?>
                        </button>
                    </form>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="delete" value="<?= $index ?>">
                        <button type="submit" class="btn-delete">삭제</button>
                    </form>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
    
    <?php if (empty($tasks)): ?>
        <p class="empty-msg">등록된 할 일이 없습니다.</p>
    <?php endif; ?>
</div>

</body>
</html>