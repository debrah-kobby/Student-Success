<?php
/**
 * auth.php
 * 
 * Authentication Helper Functions & Temporary Demo Data
 * -------------------------------------------------------
 * University of Professional Studies, Accra (UPSA)
 * 
 * Security Implementation:
 * 1. Uses password_hash(..., PASSWORD_DEFAULT) for secure one-way hashing.
 * 2. Uses password_verify() to validate credentials securely without plain-text comparison.
 * 3. Stores user data as raw, unescaped values; escaping with htmlspecialchars()
 *    is applied at the presentation layer when displaying in HTML.
 * 4. Prepared for PostgreSQL: When PostgreSQL is connected in Stage 11,
 *    we will simply replace get_all_users() with a PDO SELECT query and
 *    register_student_session() with a PDO INSERT query.
 */

// Step 1: Ensure session is active
if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    session_start();
}

/**
 * Returns the list of all available accounts.
 * Combines temporary demonstration accounts with any newly registered students in the session.
 * 
 * @return array List of user accounts with password hashes
 */
function get_all_users() {
    // Generate secure password hash for the demonstration accounts
    // Password for all 3 demo accounts is: password123
    static $cachedUsers = null;

    if ($cachedUsers === null) {
        $demoPasswordHash = password_hash('password123', PASSWORD_DEFAULT);

        $cachedUsers = [
            [
                'id' => 1,
                'name' => 'Kofi Annan Mensah',
                'student_id' => '10293847',
                'username' => 'student',
                'email' => 'student@upsa.edu.gh',
                // Hashed password using password_hash()
                'password_hash' => $demoPasswordHash,
                'role' => 'student'
            ],
            [
                'id' => 2,
                'name' => 'Dr. Emmanuel Osei',
                'student_id' => null,
                'username' => 'lecturer',
                'email' => 'lecturer@upsa.edu.gh',
                // Hashed password using password_hash()
                'password_hash' => $demoPasswordHash,
                'role' => 'lecturer'
            ],
            [
                'id' => 3,
                'name' => 'Naa Adjeley Sowah',
                'student_id' => null,
                'username' => 'admin',
                'email' => 'admin@upsa.edu.gh',
                // Hashed password using password_hash()
                'password_hash' => $demoPasswordHash,
                'role' => 'admin'
            ]
        ];
    }

    // If any students registered during this browser session, add them to the list
    if (isset($_SESSION['registered_users']) && is_array($_SESSION['registered_users'])) {
        return array_merge($cachedUsers, $_SESSION['registered_users']);
    }

    return $cachedUsers;
}

/**
 * Authenticates a user by username OR email and password using password_verify().
 * 
 * @param string $usernameOrEmail The username or email entered by the user
 * @param string $password The plain-text password entered
 * @return array|null Returns the user array if matched, or null if invalid
 */
function authenticate_user($usernameOrEmail, $password) {
    $allUsers = get_all_users();
    $cleanIdentifier = strtolower(trim($usernameOrEmail));

    foreach ($allUsers as $user) {
        $matchesUsername = strtolower($user['username']) === $cleanIdentifier;
        $matchesEmail = strtolower($user['email']) === $cleanIdentifier;

        if ($matchesUsername || $matchesEmail) {
            // Verify the entered password against the stored password hash
            if (password_verify($password, $user['password_hash'])) {
                return $user;
            }
        }
    }

    return null;
}

/**
 * Checks if a username or email is already taken.
 * 
 * @param string $username
 * @param string $email
 * @return bool True if already taken, false otherwise
 */
function user_exists($username, $email) {
    $allUsers = get_all_users();
    $cleanUsername = strtolower(trim($username));
    $cleanEmail = strtolower(trim($email));

    foreach ($allUsers as $user) {
        if (strtolower($user['username']) === $cleanUsername || strtolower($user['email']) === $cleanEmail) {
            return true;
        }
    }

    return false;
}

/**
 * Registers a new student into the temporary session store with a secure password hash.
 * Values are stored in raw format (clean text) and escaped only when displayed in HTML.
 * 
 * @param array $studentData Array containing name, student_id, username, email, password
 * @return bool True on success
 */
function register_student_session($studentData) {
    if (!isset($_SESSION['registered_users'])) {
        $_SESSION['registered_users'] = [];
    }

    // Generate secure password hash using PHP's native password_hash()
    $hashedPassword = password_hash($studentData['password'], PASSWORD_DEFAULT);

    $newStudent = [
        'id' => count($_SESSION['registered_users']) + 10,
        // Store normal unescaped values in data storage
        'name' => trim($studentData['name']),
        'student_id' => trim($studentData['student_id']),
        'username' => trim($studentData['username']),
        'email' => trim($studentData['email']),
        'password_hash' => $hashedPassword,
        'role' => 'student' // Only students can self-register
    ];

    $_SESSION['registered_users'][] = $newStudent;
    return true;
}

/**
 * Helper to check if a user is currently logged in.
 * 
 * @return bool
 */
function is_logged_in() {
    return isset($_SESSION['user']) && !empty($_SESSION['user']);
}

/**
 * Returns the currently logged in user, or null.
 * 
 * @return array|null
 */
function get_current_user_data() {
    return $_SESSION['user'] ?? null;
}

/**
 * Logs out the current user by clearing the session data.
 */
function logout_user() {
    unset($_SESSION['user']);
    unset($_SESSION['logged_in']);
}
?>
