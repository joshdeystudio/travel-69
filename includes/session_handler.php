<?php
/**
 * ==============================================================
 * TRAVEL 69 - BUS TICKET RESERVATION SYSTEM
 * MySQL-Backed PHP Session Handler (includes/session_handler.php)
 * ==============================================================
 * Ensures PHP sessions persist across stateless/serverless
 * environments (such as Vercel) where local /tmp is ephemeral.
 */

class DbSessionHandler implements SessionHandlerInterface
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function open(string $path, string $name): bool
    {
        try {
            $this->pdo->exec("
                CREATE TABLE IF NOT EXISTS `sessions` (
                    `id` VARCHAR(128) NOT NULL PRIMARY KEY,
                    `data` MEDIUMTEXT NOT NULL,
                    `last_access` INT UNSIGNED NOT NULL,
                    INDEX `idx_sessions_last_access` (`last_access`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");
            return true;
        } catch (Throwable $e) {
            error_log('Session table init error: ' . $e->getMessage());
            return false;
        }
    }

    public function close(): bool
    {
        return true;
    }

    public function read(string $id): string|false
    {
        try {
            $stmt = $this->pdo->prepare("SELECT `data` FROM `sessions` WHERE `id` = ? LIMIT 1");
            $stmt->execute([$id]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return $row ? (string)$row['data'] : '';
        } catch (Throwable $e) {
            error_log('Session read error: ' . $e->getMessage());
            return '';
        }
    }

    public function write(string $id, string $data): bool
    {
        try {
            $stmt = $this->pdo->prepare("
                INSERT INTO `sessions` (`id`, `data`, `last_access`)
                VALUES (?, ?, ?)
                ON DUPLICATE KEY UPDATE `data` = VALUES(`data`), `last_access` = VALUES(`last_access`)
            ");
            return $stmt->execute([$id, $data, time()]);
        } catch (Throwable $e) {
            error_log('Session write error: ' . $e->getMessage());
            return false;
        }
    }

    public function destroy(string $id): bool
    {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM `sessions` WHERE `id` = ?");
            return $stmt->execute([$id]);
        } catch (Throwable $e) {
            error_log('Session destroy error: ' . $e->getMessage());
            return false;
        }
    }

    public function gc(int $max_lifetime): int|false
    {
        try {
            $cutoff = time() - $max_lifetime;
            $stmt = $this->pdo->prepare("DELETE FROM `sessions` WHERE `last_access` < ?");
            $stmt->execute([$cutoff]);
            return $stmt->rowCount();
        } catch (Throwable $e) {
            error_log('Session gc error: ' . $e->getMessage());
            return false;
        }
    }
}
