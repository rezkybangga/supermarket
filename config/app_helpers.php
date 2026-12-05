<?php

if (!function_exists('getDefaultSettings')) {
    function getDefaultSettings()
    {
        return [
            'login_store_name'   => 'SUMBER BAROKAH',
            'app_name'           => 'Aplikasi Point of Sales (POS)',
            'sidebar_store_name' => 'SUMBER BAROKAH',
            'store_address'      => 'Jl. Kenanga No.6, Jember - Jawa Timur',
            'store_phone'        => '0812-3456-7890',
            'store_icon'         => 'bi-shop-window',
            'store_logo_url'     => '',
        ];
    }
}

if (!function_exists('sanitizeStoreIcon')) {
    function sanitizeStoreIcon($icon)
    {
        $icon = trim((string) $icon);
        return preg_match('/^bi-[a-z0-9-]+$/', $icon) ? $icon : 'bi-shop-window';
    }
}

if (!function_exists('sanitizeStoreLogoUrl')) {
    function sanitizeStoreLogoUrl($url)
    {
        $url = trim((string) $url);
        if ($url === '') {
            return '';
        }
        if (preg_match('#^https?://#i', $url)) {
            return $url;
        }
        if (preg_match('#^data:image/(png|jpeg|jpg|webp|gif);base64,[A-Za-z0-9+/=]+$#i', $url)) {
            return $url;
        }
        return '';
    }
}

if (!function_exists('renderStoreLogoHtml')) {
    function renderStoreLogoHtml(array $settings, $imgStyle = 'width: 100%; height: 100%; object-fit: cover; border-radius: 50%;', $iconClass = '')
    {
        $logoUrl = sanitizeStoreLogoUrl($settings['store_logo_url'] ?? '');
        if ($logoUrl !== '') {
            return '<img src="' . htmlspecialchars($logoUrl, ENT_QUOTES) . '" alt="Logo Toko" style="' . htmlspecialchars($imgStyle, ENT_QUOTES) . '">';
        }
        $icon = sanitizeStoreIcon($settings['store_icon'] ?? 'bi-shop-window');
        return '<i class="bi ' . htmlspecialchars($icon . ($iconClass ? ' ' . $iconClass : ''), ENT_QUOTES) . '"></i>';
    }
}

if (!function_exists('ensureSettingsTable')) {
    function ensureSettingsTable(PDO $pdo)
    {
        $pdo->exec(
            "CREATE TABLE IF NOT EXISTS `settings` (
                `setting_key` varchar(64) NOT NULL,
                `setting_value` mediumtext NOT NULL,
                PRIMARY KEY (`setting_key`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci"
        );

        $stmt = $pdo->prepare(
            "INSERT IGNORE INTO `settings` (`setting_key`, `setting_value`) VALUES (?, ?)"
        );
        foreach (getDefaultSettings() as $key => $val) {
            $stmt->execute([$key, $val]);
        }
    }
}

if (!function_exists('getAppSettings')) {
    function getAppSettings(PDO $pdo, $refresh = false)
    {
        static $cached = null;
        if ($cached !== null && !$refresh) {
            return $cached;
        }

        $defaults = getDefaultSettings();
        try {
            $rows = $pdo->query("SELECT `setting_key`, `setting_value` FROM `settings`")->fetchAll(PDO::FETCH_KEY_PAIR);
            $cached = array_merge($defaults, $rows ?: []);
        } catch (PDOException $e) {
            if ($e->getCode() === '42S02' || strpos($e->getMessage(), '1146') !== false) {
                try {
                    ensureSettingsTable($pdo);
                } catch (PDOException $ignored) {
                }
            }
            $cached = $defaults;
        }

        return $cached;
    }
}

if (!function_exists('saveAppSettings')) {
    function saveAppSettings(PDO $pdo, array $input)
    {
        $defaults = getDefaultSettings();
        $sql = "INSERT INTO `settings` (`setting_key`, `setting_value`)
                VALUES (?, ?)
                ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`)";

        $save = function () use ($pdo, $defaults, $input, $sql) {
            $stmt = $pdo->prepare($sql);
            foreach ($defaults as $key => $defaultVal) {
                if (array_key_exists($key, $input)) {
                    $val = trim((string) $input[$key]);
                    if ($key === 'store_icon') {
                        $val = sanitizeStoreIcon($val);
                    } elseif ($key === 'store_logo_url') {
                        $val = sanitizeStoreLogoUrl($val);
                    } elseif ($val === '' && in_array($key, ['login_store_name', 'app_name', 'sidebar_store_name'], true)) {
                        $val = $defaultVal;
                    }
                    $stmt->execute([$key, $val]);
                }
            }
        };

        try {
            $save();
        } catch (PDOException $e) {
            if ($e->getCode() === '42S02' || strpos($e->getMessage(), '1146') !== false) {
                ensureSettingsTable($pdo);
                $save();
            } elseif ($e->getCode() === '22001' || strpos($e->getMessage(), '1406') !== false) {
                $pdo->exec("ALTER TABLE `settings` MODIFY COLUMN `setting_value` MEDIUMTEXT NOT NULL");
                $save();
            } else {
                throw $e;
            }
        }

        getAppSettings($pdo, true);
    }
}

if (!function_exists('setFlash')) {
    function setFlash($type, $title, $message)
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION['flash'] = [
                'type'    => $type,
                'title'   => $title,
                'message' => $message,
            ];
        }
    }
}

if (!function_exists('consumeFlash')) {
    function consumeFlash()
    {
        if (session_status() === PHP_SESSION_ACTIVE && !empty($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }

        if (isset($_GET['success'])) {
            $code = (string) $_GET['success'];
            if ($code === 'add') {
                return ['type' => 'success', 'title' => 'Berhasil Ditambahkan', 'message' => 'Data baru berhasil disimpan.'];
            }
            if ($code === 'update') {
                return ['type' => 'success', 'title' => 'Berhasil Diperbarui', 'message' => 'Perubahan data berhasil disimpan.'];
            }
            if ($code === 'delete') {
                return ['type' => 'success', 'title' => 'Berhasil Dihapus', 'message' => 'Data berhasil dihapus.'];
            }
            return ['type' => 'success', 'title' => 'Berhasil', 'message' => 'Operasi berhasil dijalankan.'];
        }

        if (isset($_GET['updated'])) {
            return ['type' => 'success', 'title' => 'Berhasil Diperbarui', 'message' => 'Perubahan data berhasil disimpan.'];
        }

        if (isset($_GET['deleted'])) {
            return ['type' => 'success', 'title' => 'Berhasil Dihapus', 'message' => 'Data berhasil dihapus.'];
        }

        if (isset($_GET['error']) && $_GET['error'] !== '') {
            return ['type' => 'error', 'title' => 'Gagal', 'message' => (string) $_GET['error']];
        }

        return null;
    }
}
