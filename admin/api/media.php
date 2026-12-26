<?php
/**
 * Media API Endpoint
 * Handles media upload, listing, updating, and deletion
 */

require_once '../../config.php';
require_once '../auth.php';

header('Content-Type: application/json');

$auth = new Auth($pdo);
$auth->requireLogin();

$method = $_SERVER['REQUEST_METHOD'];

/**
 * Read and decode JSON request body once per request.
 * Returns an associative array or an empty array if no valid JSON is present.
 */
function getJsonInput() {
    static $cached = null;

    if ($cached !== null) {
        return $cached;
    }

    $raw = file_get_contents('php://input');
    if ($raw === false || $raw === '') {
        $cached = [];
        return $cached;
    }

    $data = json_decode($raw, true);
    if (!is_array($data)) {
        $data = [];
    }

    $cached = $data;
    return $cached;
}

try {
    // Add debug info for development
    if (defined('DEBUG_MODE') && DEBUG_MODE) {
        error_log('Media API Request: ' . $method . ' from ' . $_SERVER['REMOTE_ADDR'] ?? 'unknown');
    }
    
    switch ($method) {
        case 'GET':
            handleGetMedia();
            break;
        case 'POST':
            handleUploadMedia();
            break;
        case 'PUT':
            handleUpdateMedia();
            break;
        case 'DELETE':
            handleDeleteMedia();
            break;
        default:
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    }
} catch (Exception $e) {
    http_response_code(500);
    error_log('Media API Error: ' . $e->getMessage() . ' in ' . $e->getFile() . ' on line ' . $e->getLine());
    
    // Check if it's a database connection issue
    if (strpos($e->getMessage(), 'SQLSTATE') !== false || strpos($e->getMessage(), 'database') !== false) {
        echo json_encode([
            'success' => false, 
            'message' => 'Database connection error. Please check database configuration.',
            'error_type' => 'database',
            'debug' => [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'original_message' => $e->getMessage()
            ]
        ]);
    } elseif (strpos($e->getMessage(), 'require_login') !== false) {
        echo json_encode([
            'success' => false, 
            'message' => 'Authentication required. Please log in again.',
            'error_type' => 'auth',
            'debug' => [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]
        ]);
    } else {
        echo json_encode([
            'success' => false, 
            'message' => 'Server error: ' . $e->getMessage(),
            'error_type' => 'server',
            'debug' => [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]
        ]);
    }
}

function handleGetMedia() {
    global $pdo;
    
    $page = max(1, (int)($_GET['page'] ?? 1));
    $limit = max(1, min(100, (int)($_GET['limit'] ?? 20)));
    $search = $_GET['search'] ?? '';
    
    $offset = ($page - 1) * $limit;
    
    $whereClause = '';
    $params = [];
    
    if ($search) {
        $whereClause = 'WHERE title LIKE ? OR alt_text LIKE ?';
        $params = ["%$search%", "%$search%"];
    }
    
    // Get total count
    $countSql = "SELECT COUNT(*) as total FROM media $whereClause";
    $stmt = $pdo->prepare($countSql);
    $stmt->execute($params);
    $total = (int)$stmt->fetch()['total'];
    
    // Get media files (LIMIT/OFFSET as integers for native MySQL prepared statements)
    $sql = "SELECT * FROM media $whereClause ORDER BY created_at DESC LIMIT $limit OFFSET $offset";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $media = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'data' => $media,
        'pagination' => [
            'page' => $page,
            'limit' => $limit,
            'total' => $total,
            'pages' => $limit > 0 ? (int)ceil($total / $limit) : 1
        ]
    ]);
}

function handleUploadMedia() {
    global $pdo, $auth;
    
    // First, support base64 uploads sent as regular POST fields (used by new admin UI)
    $input = [];
    if (isset($_POST['data'], $_POST['name'])) {
        $input['data'] = $_POST['data'];
        $input['name'] = $_POST['name'];
        if (isset($_POST['size'])) {
            $input['size'] = (int) $_POST['size'];
        }
        if (isset($_POST['type'])) {
            $input['type'] = $_POST['type'];
        }
    } else {
        // Fallback: JSON base64 uploads (application/json)
        $jsonInput = getJsonInput();
        if (is_array($jsonInput)) {
            $input = $jsonInput;
        }
    }

    if (is_array($input) && isset($input['data'], $input['name'])) {
        $rawData      = $input['data'];
        $originalName = $input['name'];
        $reportedSize = isset($input['size']) ? (int)$input['size'] : 0;
        $clientType   = $input['type'] ?? '';

        $binary = base64_decode($rawData, true);
        if ($binary === false) {
            error_log('Media upload failed: Invalid base64 data for file ' . $originalName);
            echo json_encode(['success' => false, 'message' => 'Invalid file data']);
            return;
        }

        $size = strlen($binary);
        if ($reportedSize > 0 && $size > 0 && abs($size - $reportedSize) > 1024) {
            error_log('Media upload warning: reported size and decoded size differ for ' . $originalName . ' (reported ' . $reportedSize . ', decoded ' . $size . ')');
        }

        // Enforce 10MB limit server-side
        if ($size > 10 * 1024 * 1024) {
            echo json_encode(['success' => false, 'message' => 'File too large (max 10MB)']);
            return;
        }

        // Detect/validate mime type - prefer server-side detection when available
        $mimeType = $clientType;
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            if ($finfo) {
                $detected = finfo_buffer($finfo, $binary);
                if ($detected) {
                    $mimeType = $detected;
                }
                finfo_close($finfo);
            }
        }

        $isImage = $mimeType && strpos($mimeType, 'image/') === 0;
        $isVideo = $mimeType && strpos($mimeType, 'video/') === 0;
        $isPdf   = ($mimeType === 'application/pdf');

        // Map to logical file type column used in schema
        $fileType = $isImage ? 'image' : ($isVideo ? 'video' : 'document');

        if (!$isImage && !$isVideo && !$isPdf) {
            error_log('Media upload blocked (base64). Mime type: ' . $mimeType . ' Name: ' . $originalName);
            echo json_encode(['success' => false, 'message' => 'File type not allowed']);
            return;
        }

        // Create upload directory if it doesn't exist
        $uploadDir = '../../images/uploads/';
        if (!is_dir($uploadDir)) {
            if (!mkdir($uploadDir, 0755, true)) {
                error_log('Media upload failed (base64): Could not create directory ' . $uploadDir);
                echo json_encode(['success' => false, 'message' => 'Upload directory does not exist and could not be created']);
                return;
            }
        }
        
        // Check if directory is writable
        if (!is_writable($uploadDir)) {
            error_log('Media upload failed (base64): Directory not writable ' . $uploadDir);
            echo json_encode(['success' => false, 'message' => 'Upload directory is not writable. Please check folder permissions.']);
            return;
        }
        
        // Generate unique filename
        $extension = pathinfo($originalName, PATHINFO_EXTENSION);
        $filename  = uniqid() . '_' . time() . ($extension ? ('.' . $extension) : '');
        $filepath  = $uploadDir . $filename;

        if (file_put_contents($filepath, $binary) === false) {
            error_log('Media upload failed (base64): file_put_contents failed for ' . $filepath);
            echo json_encode(['success' => false, 'message' => 'Failed to write uploaded file to disk.']);
            return;
        }

        // Save to database
        $user = $auth->getCurrentUser();
        $stmt = $pdo->prepare("INSERT INTO media (filename, original_filename, file_path, file_url, file_type, file_size, mime_type, uploaded_by, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
        $relativePath = 'images/uploads/' . $filename;
        $stmt->execute([
            $filename,
            $originalName,
            $relativePath,
            $relativePath,
            $fileType,
            $size,
            $mimeType,
            $user['id']
        ]);

        $mediaId = $pdo->lastInsertId();

        echo json_encode([
            'success' => true,
            'message' => 'File uploaded successfully',
            'data' => [
                'id' => $mediaId,
                'filename' => $filename,
                'url' => 'images/uploads/' . $filename,
                'original_name' => $originalName
            ]
        ]);
        return;
    }

    // Fallback: classic $_FILES-based upload for legacy clients
    // Support both 'file' (frontend) and 'media' (legacy) field names
    $field = null;
    if (isset($_FILES['file'])) {
        $field = 'file';
    } elseif (isset($_FILES['media'])) {
        $field = 'media';
    }

    if ($field === null) {
        error_log('Media upload failed: No file field found. FILES: ' . print_r($_FILES, true));
        echo json_encode(['success' => false, 'message' => 'No file uploaded']);
        return;
    }
    
    $file = $_FILES[$field];
    
    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errorMessages = [
            UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize in php.ini',
            UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE in HTML form',
            UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
            UPLOAD_ERR_NO_FILE => 'No file was uploaded',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary upload folder',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk (check permissions)',
            UPLOAD_ERR_EXTENSION => 'Upload stopped by PHP extension'
        ];
        $message = $errorMessages[$file['error']] ?? 'Unknown upload error';
        error_log('Media upload failed: ' . $message . ' (Error code: ' . $file['error'] . ')');
        echo json_encode(['success' => false, 'message' => $message, 'error_code' => $file['error']]);
        return;
    }
    
    // Validate file - allow any image/*, any video/* and PDF
    $mimeType = $file['type'] ?? '';
    $isImage = strpos($mimeType, 'image/') === 0;
    $isVideo = strpos($mimeType, 'video/') === 0;
    $isPdf   = ($mimeType === 'application/pdf');

    // Map to logical file type column used in schema
    $fileType = $isImage ? 'image' : ($isVideo ? 'video' : 'document');

    if (!$isImage && !$isVideo && !$isPdf) {
        // Log unexpected mime type for debugging
        error_log('Media upload blocked. Mime type: ' . $mimeType . ' Name: ' . ($file['name'] ?? '')); 
        echo json_encode(['success' => false, 'message' => 'File type not allowed']);
        return;
    }
    
    // Check file size (10MB max)
    if ($file['size'] > 10 * 1024 * 1024) {
        echo json_encode(['success' => false, 'message' => 'File too large (max 10MB)']);
        return;
    }
    
    // Create upload directory if it doesn't exist
    $uploadDir = '../../images/uploads/';
    if (!is_dir($uploadDir)) {
        if (!mkdir($uploadDir, 0755, true)) {
            error_log('Media upload failed: Could not create directory ' . $uploadDir);
            echo json_encode(['success' => false, 'message' => 'Upload directory does not exist and could not be created']);
            return;
        }
    }
    
    // Check if directory is writable
    if (!is_writable($uploadDir)) {
        error_log('Media upload failed: Directory not writable ' . $uploadDir);
        echo json_encode(['success' => false, 'message' => 'Upload directory is not writable. Please check folder permissions.']);
        return;
    }
    
    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $filepath = $uploadDir . $filename;
    
    // Attempt to move uploaded file
    error_log('Attempting to move uploaded file from ' . $file['tmp_name'] . ' to ' . $filepath);
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        // Save to database
        $user = $auth->getCurrentUser();
        $stmt = $pdo->prepare("INSERT INTO media (filename, original_filename, file_path, file_url, file_type, file_size, mime_type, uploaded_by, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
        $relativePath = 'images/uploads/' . $filename;
        $stmt->execute([
            $filename,
            $file['name'],
            $relativePath,
            $relativePath,
            $fileType,
            $file['size'],
            $file['type'],
            $user['id']
        ]);
        
        $mediaId = $pdo->lastInsertId();
        
        echo json_encode([
            'success' => true,
            'message' => 'File uploaded successfully',
            'data' => [
                'id' => $mediaId,
                'filename' => $filename,
                'url' => 'images/uploads/' . $filename,
                'original_name' => $file['name']
            ]
        ]);
    } else {
        $error = error_get_last();
        $errorMsg = $error ? $error['message'] : 'Unknown error';
        error_log('Media upload failed: move_uploaded_file() failed. From: ' . $file['tmp_name'] . ' To: ' . $filepath . ' Error: ' . $errorMsg);
        echo json_encode([
            'success' => false, 
            'message' => 'Failed to move uploaded file. Check server permissions and paths.',
            'debug' => [
                'tmp_file' => $file['tmp_name'],
                'target_path' => $filepath,
                'upload_dir' => $uploadDir,
                'dir_exists' => is_dir($uploadDir),
                'dir_writable' => is_writable($uploadDir)
            ]
        ]);
    }
}

function handleUpdateMedia() {
    global $pdo;

    $input = getJsonInput();
    
    if (!isset($input['id'])) {
        echo json_encode(['success' => false, 'message' => 'Media ID required']);
        return;
    }
    
    $id = $input['id'];
    $title = $input['title'] ?? '';
    $alt_text = $input['alt_text'] ?? '';
    $caption = $input['caption'] ?? '';
    
    $checkStmt = $pdo->prepare("SELECT id FROM media WHERE id = ?");
    $checkStmt->execute([$id]);
    if (!$checkStmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Media not found']);
        return;
    }

    $stmt = $pdo->prepare("UPDATE media SET title = ?, alt_text = ?, caption = ?, updated_at = NOW() WHERE id = ?");
    $stmt->execute([$title, $alt_text, $caption, $id]);
    
    echo json_encode(['success' => true, 'message' => 'Media updated successfully']);
}

function handleDeleteMedia() {
    global $pdo;

    $input = getJsonInput();
    
    // Allow ID via query string or JSON body
    $id = $_GET['id'] ?? ($input['id'] ?? null);
    
    if (!$id) {
        echo json_encode(['success' => false, 'message' => 'Media ID required']);
        return;
    }
    
    // Get file path before deletion
    $stmt = $pdo->prepare("SELECT file_path FROM media WHERE id = ?");
    $stmt->execute([$id]);
    $media = $stmt->fetch();
    
    if (!$media) {
        echo json_encode(['success' => false, 'message' => 'Media not found']);
        return;
    }
    
    // Delete from database
    $stmt = $pdo->prepare("DELETE FROM media WHERE id = ?");
    $stmt->execute([$id]);
    
    // Delete physical file
    $filePath = '../../' . $media['file_path'];
    if (file_exists($filePath)) {
        unlink($filePath);
    }
    
    echo json_encode(['success' => true, 'message' => 'Media deleted successfully']);
}
?>
