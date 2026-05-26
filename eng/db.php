<?php

function getDB() {
    static $db = null;
    if ($db === null) {
        $dataDir = __DIR__ . '/data';
        if (!is_dir($dataDir)) {
            mkdir($dataDir, 0755, true);
        }
        $dbPath = $dataDir . '/vocabulary.db';
        $needsInit = !file_exists($dbPath);
        $db = new PDO('sqlite:' . $dbPath);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $db->exec('PRAGMA journal_mode=WAL');
        $db->exec('PRAGMA foreign_keys=ON');
        if ($needsInit) {
            initDB($db);
        }
    }
    return $db;
}

function initDB($db) {
    $db->exec("CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT UNIQUE NOT NULL,
        password_hash TEXT NOT NULL,
        is_admin INTEGER DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS dictionaries (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        description TEXT DEFAULT '',
        user_id INTEGER,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS words (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        dictionary_id INTEGER NOT NULL,
        english TEXT NOT NULL,
        spanish TEXT NOT NULL,
        FOREIGN KEY (dictionary_id) REFERENCES dictionaries(id) ON DELETE CASCADE
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS tests (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        mode TEXT NOT NULL,
        num_questions INTEGER NOT NULL,
        score REAL NOT NULL,
        max_score REAL NOT NULL,
        percentage REAL NOT NULL,
        taken_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id)
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS test_answers (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        test_id INTEGER NOT NULL,
        word_id INTEGER NOT NULL,
        user_answer TEXT,
        correct_answer TEXT NOT NULL,
        score REAL NOT NULL DEFAULT 0,
        max_score REAL NOT NULL DEFAULT 1,
        FOREIGN KEY (test_id) REFERENCES tests(id) ON DELETE CASCADE,
        FOREIGN KEY (word_id) REFERENCES words(id)
    )");

    $hash = password_hash('admin', PASSWORD_BCRYPT);
    $db->prepare("INSERT INTO users (username, password_hash, is_admin) VALUES (?, ?, 1)")->execute(['admin', $hash]);

    $dictionaries = [
        ['Saludos y Cortesía', 'Greetings and polite expressions', [
            ['hello', 'hola'], ['good morning', 'buenos días'], ['good afternoon', 'buenas tardes'],
            ['good evening', 'buenas noches'], ['goodbye', 'adiós'], ['please', 'por favor'],
            ['thank you', 'gracias'], ["you're welcome", 'de nada'], ['excuse me', 'disculpe'],
            ['sorry', 'lo siento'], ['yes', 'sí'], ['no', 'no'],
            ['how are you', 'cómo estás'], ['fine', 'bien'], ['see you later', 'hasta luego'],
        ]],
        ['Números', 'Numbers', [
            ['one', 'uno'], ['two', 'dos'], ['three', 'tres'], ['four', 'cuatro'],
            ['five', 'cinco'], ['six', 'seis'], ['seven', 'siete'], ['eight', 'ocho'],
            ['nine', 'nueve'], ['ten', 'diez'], ['hundred', 'cien'], ['thousand', 'mil'],
            ['first', 'primero'], ['second', 'segundo'], ['third', 'tercero'],
        ]],
        ['Colores', 'Colors', [
            ['red', 'rojo'], ['blue', 'azul'], ['green', 'verde'], ['yellow', 'amarillo'],
            ['white', 'blanco'], ['black', 'negro'], ['orange', 'naranja'], ['purple', 'morado'],
            ['pink', 'rosa'], ['brown', 'marrón'], ['gray', 'gris'], ['gold', 'dorado'],
            ['silver', 'plateado'],
        ]],
        ['Animales', 'Animals', [
            ['dog', 'perro'], ['cat', 'gato'], ['horse', 'caballo'], ['bird', 'pájaro'],
            ['fish', 'pez'], ['rabbit', 'conejo'], ['bear', 'oso'], ['lion', 'león'],
            ['tiger', 'tigre'], ['elephant', 'elefante'], ['monkey', 'mono'], ['snake', 'serpiente'],
            ['turtle', 'tortuga'], ['whale', 'ballena'], ['dolphin', 'delfín'],
        ]],
        ['Comida y Bebida', 'Food and drinks', [
            ['bread', 'pan'], ['water', 'agua'], ['milk', 'leche'], ['coffee', 'café'],
            ['tea', 'té'], ['rice', 'arroz'], ['chicken', 'pollo'], ['meat', 'carne'],
            ['fish', 'pescado'], ['fruit', 'fruta'], ['apple', 'manzana'], ['banana', 'plátano'],
            ['orange', 'naranja'], ['cheese', 'queso'], ['egg', 'huevo'], ['sugar', 'azúcar'],
            ['salt', 'sal'],
        ]],
        ['Familia', 'Family members', [
            ['mother', 'madre'], ['father', 'padre'], ['sister', 'hermana'], ['brother', 'hermano'],
            ['son', 'hijo'], ['daughter', 'hija'], ['grandmother', 'abuela'], ['grandfather', 'abuelo'],
            ['aunt', 'tía'], ['uncle', 'tío'], ['cousin', 'primo'], ['wife', 'esposa'],
            ['husband', 'esposo'], ['baby', 'bebé'], ['family', 'familia'],
        ]],
        ['Partes del Cuerpo', 'Body parts', [
            ['head', 'cabeza'], ['eye', 'ojo'], ['ear', 'oreja'], ['nose', 'nariz'],
            ['mouth', 'boca'], ['hand', 'mano'], ['foot', 'pie'], ['arm', 'brazo'],
            ['leg', 'pierna'], ['finger', 'dedo'], ['hair', 'pelo'], ['tooth', 'diente'],
            ['tongue', 'lengua'], ['back', 'espalda'], ['heart', 'corazón'],
        ]],
        ['El Clima', 'Weather', [
            ['sun', 'sol'], ['rain', 'lluvia'], ['cloud', 'nube'], ['wind', 'viento'],
            ['snow', 'nieve'], ['storm', 'tormenta'], ['cold', 'frío'], ['hot', 'calor'],
            ['warm', 'templado'], ['fog', 'niebla'], ['rainbow', 'arcoíris'], ['thunder', 'trueno'],
            ['lightning', 'relámpago'], ['ice', 'hielo'], ['weather', 'clima'],
        ]],
        ['Ropa', 'Clothing', [
            ['shirt', 'camisa'], ['pants', 'pantalones'], ['shoes', 'zapatos'], ['dress', 'vestido'],
            ['jacket', 'chaqueta'], ['hat', 'sombrero'], ['socks', 'calcetines'], ['skirt', 'falda'],
            ['coat', 'abrigo'], ['tie', 'corbata'], ['belt', 'cinturón'], ['gloves', 'guantes'],
            ['scarf', 'bufanda'], ['sweater', 'suéter'], ['underwear', 'ropa interior'],
        ]],
        ['Verbos Comunes', 'Common verbs', [
            ['eat', 'comer'], ['drink', 'beber'], ['sleep', 'dormir'], ['run', 'correr'],
            ['walk', 'caminar'], ['speak', 'hablar'], ['read', 'leer'], ['write', 'escribir'],
            ['work', 'trabajar'], ['play', 'jugar'], ['swim', 'nadar'], ['sing', 'cantar'],
            ['dance', 'bailar'], ['buy', 'comprar'], ['cook', 'cocinar'],
        ]],
    ];

    $stmtDict = $db->prepare("INSERT INTO dictionaries (name, description, user_id) VALUES (?, ?, NULL)");
    $stmtWord = $db->prepare("INSERT INTO words (dictionary_id, english, spanish) VALUES (?, ?, ?)");

    foreach ($dictionaries as $dict) {
        $stmtDict->execute([$dict[0], $dict[1]]);
        $dictId = $db->lastInsertId();
        foreach ($dict[2] as $word) {
            $stmtWord->execute([$dictId, $word[0], $word[1]]);
        }
    }
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: index.php');
        exit;
    }
}

function isAdmin() {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'];
}

function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('Location: dashboard.php');
        exit;
    }
}

function getUsuarioActual() {
    if (!isLoggedIn()) return null;
    $db = getDB();
    $stmt = $db->prepare("SELECT id, username, is_admin FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

function calculateScore($userAnswer, $correctAnswer, $mode) {
    if ($mode === 'easy') {
        return strcasecmp(trim($userAnswer), trim($correctAnswer)) === 0 ? 1.0 : 0.0;
    }

    $userAnswer = mb_strtolower(trim($userAnswer), 'UTF-8');
    $correctAnswer = mb_strtolower(trim($correctAnswer), 'UTF-8');

    if ($userAnswer === $correctAnswer) {
        return 1.0;
    }

    $ua = mb_str_split($userAnswer);
    $ca = mb_str_split($correctAnswer);
    $len1 = count($ua);
    $len2 = count($ca);

    if ($len1 === 0 || $len2 === 0) return 0.0;

    $matrix = [];
    for ($i = 0; $i <= $len1; $i++) $matrix[$i][0] = $i;
    for ($j = 0; $j <= $len2; $j++) $matrix[0][$j] = $j;

    for ($i = 1; $i <= $len1; $i++) {
        for ($j = 1; $j <= $len2; $j++) {
            $cost = $ua[$i - 1] === $ca[$j - 1] ? 0 : 1;
            $matrix[$i][$j] = min(
                $matrix[$i - 1][$j] + 1,
                $matrix[$i][$j - 1] + 1,
                $matrix[$i - 1][$j - 1] + $cost
            );
        }
    }

    $dist = $matrix[$len1][$len2];
    if ($dist === 0) return 1.0;
    if ($dist === 1) return 0.5;
    return 0.0;
}
