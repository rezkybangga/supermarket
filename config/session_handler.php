<?php

/**
 * Database-backed PHP session handler so sessions persist across
 * stateless/serverless invocations (e.g. Vercel) as well as local XAMPP.
 */
class DbSessionHandler implements SessionHandlerInterface
{
    /** @var PDO */
    private $pdo;

    /** @var int */
    private $maxLifetime;

    /** @var bool */
    private $tableChecked = false;

    public function __construct(PDO $pdo, $maxLifetime = 86400)
    {
        $this->pdo = $pdo;
        $this->maxLifetime = (int) $maxLifetime;
    }

    private function ensureTable()
    {
        if ($this->tableChecked) {
            return;
        }
        $this->pdo->exec(
            "CREATE TABLE IF NOT EXISTS `sessions` (
                `id` varchar(128) NOT NULL,
                `data` mediumtext NOT NULL,
                `last_activity` int(11) NOT NULL,
                PRIMARY KEY (`id`),
                KEY `idx_last_activity` (`last_activity`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci"
        );
        $this->tableChecked = true;
    }

    private function isMissingTableError(PDOException $e)
    {
        return $e->getCode() === '42S02' || strpos($e->getMessage(), '1146') !== false;
    }

    #[\ReturnTypeWillChange]
    public function open($path, $name)
    {
        return true;
    }

    #[\ReturnTypeWillChange]
    public function close()
    {
        return true;
    }

    #[\ReturnTypeWillChange]
    public function read($id)
    {
        $cutoff = time() - $this->maxLifetime;
        $sql = "SELECT `data` FROM `sessions` WHERE `id` = ? AND `last_activity` >= ? LIMIT 1";

        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$id, $cutoff]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return $row ? (string) $row['data'] : '';
        } catch (PDOException $e) {
            if ($this->isMissingTableError($e)) {
                $this->ensureTable();
                return '';
            }
            return '';
        }
    }

    #[\ReturnTypeWillChange]
    public function write($id, $data)
    {
        $now = time();
        $sql = "INSERT INTO `sessions` (`id`, `data`, `last_activity`)
                VALUES (?, ?, ?)
                ON DUPLICATE KEY UPDATE `data` = VALUES(`data`), `last_activity` = VALUES(`last_activity`)";

        try {
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$id, $data, $now]);
        } catch (PDOException $e) {
            if ($this->isMissingTableError($e)) {
                $this->ensureTable();
                $stmt = $this->pdo->prepare($sql);
                return $stmt->execute([$id, $data, $now]);
            }
            return false;
        }
    }

    #[\ReturnTypeWillChange]
    public function destroy($id)
    {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM `sessions` WHERE `id` = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            if ($this->isMissingTableError($e)) {
                return true;
            }
            return false;
        }
    }

    #[\ReturnTypeWillChange]
    public function gc($max_lifetime)
    {
        $cutoff = time() - (int) $max_lifetime;
        try {
            $stmt = $this->pdo->prepare("DELETE FROM `sessions` WHERE `last_activity` < ?");
            $stmt->execute([$cutoff]);
            return $stmt->rowCount();
        } catch (PDOException $e) {
            return 0;
        }
    }
}
